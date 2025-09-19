<?php

namespace FacturaScripts\Plugins\IeOcultaMenus\Controller;

use FacturaScripts\Core\Controller\ListAlbaranCliente as ParentClass;

class ListAlbaranCliente extends ParentClass
{
    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = '';
        $data['title'] = 'warehouses';
        $data['icon'] = 'fa-solid fa-warehouse';
        return $data;
    }
}