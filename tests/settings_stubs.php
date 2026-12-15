<?php

function wa(): object
{
    return new class {
        public function getConfig(): self
        {
            return $this;
        }

        public function systemOption(string $key): bool
        {
            return false;
        }
    };
}

function _wd(string $domain, string $text): string
{
    return $text;
}
