<?php

require $argv[1] . '/wa-system/vendors/smarty3/Smarty.class.php';

require __DIR__ . '/settings_stubs.php';

$smarty = new Smarty();
$cache = sys_get_temp_dir() . '/avito-' . bin2hex(random_bytes(8));
mkdir($cache, 0700);
$smarty->setCompileDir($cache);
$smarty->assign([
    'wa' => new class {
        public function csrf(): string
        {
            return '';
        }
    },
    'profile' => ['uuid' => 'profile'],
    'profile_uuid' => 'profile',
    'company_uuid' => 'company',
    'settings' => ['marketplace_company' => '12345'],
]);
try {
    $path = dirname(__DIR__) . '/templates/actions/profile/';
    $smarty->fetch($path . 'Settings.html');
    $html = $smarty->fetch($path . 'SettingsCompanyDialog.html');
    if (!str_contains($html, 'pattern="[1-9][0-9]{0,31}"') || !str_contains($html, 'value="12345"')) {
        throw new RuntimeException('Invalid Avito account input');
    }
} finally {
    foreach (glob($cache . '/*') as $file) {
        unlink($file);
    }
    rmdir($cache);
}
