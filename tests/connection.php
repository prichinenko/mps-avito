<?php

declare(strict_types=1);

require __DIR__ . '/behavior.php';
require_once dirname(__DIR__) . '/lib/classes/mpsAvitoConnection.class.php';

$probe = new class ([]) extends mpsAvitoConnection {
    public bool $malformed = false;

    protected function companyApi(array $scope): mpsAvitoApi
    {
        return $this;
    }

    protected function credentials(): array
    {
        return ['account' => '123', 'token' => 'fixture'];
    }

    protected function queue(string $accountId, callable $send): array
    {
        return $send();
    }

    protected function request(string $path, ?string $token, ?array $form = null): array
    {
        check(str_starts_with($path, '/core/v1/items?page=1&per_page=1&'), 'Expected one listing');
        return [200, $this->malformed ? '{}' : '{"resources":[],"meta":{"page":1,"per_page":1}}', 60];
    }
};
$company = ['company_uuid' => 'fixture', 'marketplace_company' => '123'];
check($probe->check($company)['verified'] === ['account', 'catalog'], 'Catalog permission');
foreach ([403 => '456', 502 => '123'] as $code => $id) {
    $probe->malformed = true;
    try {
        $probe->check(['marketplace_company' => $id] + $company);
        throw new RuntimeException('Invalid company or response accepted');
    } catch (waException $error) {
        check($error->getCode() === $code, 'Unexpected error');
    }
}
echo "Avito catalog access OK\n";
