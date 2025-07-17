<?php

namespace MaarchCourrier\ExternalSignatureBook\Domain\Goodflag;

use MaarchCourrier\Core\Domain\Authorization\Port\PrivilegeInterface;

class GoodflagPrivilege implements PrivilegeInterface
{
    public function getName(): string
    {
        return 'admin_goodflag';
    }
}
