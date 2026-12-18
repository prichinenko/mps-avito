<?php

/** Declares the minimum versions and extensions checked by Webasyst Installer. */

return [
    'app.installer' => ['strict' => true, 'version' => '>=3.7.0'],
    'app.mps' => ['version' => '>=1.0.77', 'strict' => true],
    'php' => ['version' => '>=8.2', 'strict' => true],
    'php.curl' => ['strict' => true],
    'php.mbstring' => ['strict' => true],
    'php.simplexml' => ['strict' => true],
];
