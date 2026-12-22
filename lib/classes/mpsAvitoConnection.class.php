<?php

declare(strict_types=1);

class mpsAvitoConnection extends mpsAvitoApi
{
    protected function companyApi(array $scope): mpsAvitoApi
    {
        return new mpsAvitoApi((new mpsProfile($scope['profile_uuid']))->api_auth);
    }

    public function check(array $scope): array
    {
        $verified = ['account'];
        if (empty($scope['company_uuid'])) {
            $id = $this->credentials()['account'];
        } else {
            // RU: listings сверяет владельца до запроса и соблюдает очередь продавца.
            // EN: listings checks account ownership before using the seller queue.
            $id = (string)$scope['marketplace_company'];
            $result = $this->companyApi($scope)->listings($id, 1, 1);
            $items = $result['resources'] ?? null;
            if (
                !is_array($items) || !array_is_list($items) || count($items) > 1
                || ($result['meta']['page'] ?? null) !== 1 || ($result['meta']['per_page'] ?? null) !== 1
            ) {
                throw self::invalidResponse();
            }
            $verified[] = 'catalog';
        }
        return [
            'accounts' => [['id' => $id, 'name' => $scope['name'] ?? 'Avito', 'can_add' => true]],
            'verified' => $verified,
        ];
    }
}
