<?php

/**
 * Copyright (c) D3 Data Development (Inh. Thomas Dartsch)
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * https://www.d3data.de
 *
 * @copyright (C) D3 Data Development (Inh. Thomas Dartsch)
 * @author    D3 Data Development - Daniel Seifert <info@shopmodule.com>
 * @link      https://www.oxidmodule.com
 */

namespace D3\Articlevoucher\Setup;

use D3\ModCfg\Application\Model\Install\d3install_updatebase;

/**
 * Class d3articlevoucher_update
 */
class d3articlevoucher_update extends d3install_updatebase
{
    /*******************************************************************************************/
    /***** Standardwerte für aufgerufene Funktionen ********************************************/
    /*******************************************************************************************/

    public $sModKey = 'd3articlevoucher';
    public $sModName = 'Artikelgutscheine';
    public $sModVersion = '5.0.2.0';
    public $sModRevision = '5020';
    public $sBaseConf = '--------------------------------------------------------------------------------
WY1v2==d2x2TWVwVjBZTzdzL2p3NTdMUmt6OHdIQ2RiekNWS3lsaHc3UitEL3Y5UUk1ZWpSall3RGtJN
npwNTB0OXBQSVNpL3lnR3ozTHVkUFVJYlhXa0dJak5Sc0t5VjR1end2TEp2MWUyWjNDSXBkRkYvenByN
GtLWEkvUTVqdmMvNjYzMjVyOVB5RWsvTzhQUUxka1RhQ0NrQWpiWjRKcWVTV2lJdWhFa2VTQ2JiUXBSU
nQweDB0eXNiUG1kbWZLYWRxUDNWcXhiU3QzTFRvOGlBbFVaUXhSRUxSKzJTY3M3M2JWYjFwdkFUdE41R
k5KbENOY1hGdDQwTW5Yc3ZodVRvOTRPZHZjL0RlRW5CNzU3K1FZZUF0akpxaVJnV3hzWVNsR3RMTEFsT
G1UaFpvN2lTYjlkRXlTWjNENEZ5YWsvcGVhL2hPOU1QaFViT0g2K0ZsMXZ3ODhRPT0=
--------------------------------------------------------------------------------';
    public $sRequirements = '';

    public $sBaseValue = '';

    protected $_aUpdateMethods = [
        [
            'check' => 'checkModCfgItemExist', // prüft mod-cfg-Eintrag und legt ihn ggf. an
            'do'    => 'updateModCfgItemExist',
        ],
        [
            'check' => 'checkFields', // prüft Felder in Tabelle und legt sie ggf. an bzw. modifiziert diese
            'do'    => 'fixFields',
        ],
        [
            'check' => 'checkModCfgSameRevision', // prüft mod-cfg-Eintrag und aktualisiert diesen ggf.
            'do'    => 'updateModCfgSameRevision',
        ],
    ];

    // Standardwerte für checkFields(), _addTable() und fixFields()
    public $aFields = [
        [
            'sTableName' => 'oxvoucherseries',
            'sFieldName' => 'OXDISCOUNTTYPE',
            'sType' => "ENUM('percent','absolute','discount')",
            'blNull' => false,
            'sDefault' => 'absolute',
            'sComment' => false,
            'sExtra' => '',
            'blMultilang' => false,
        ],
        [
            'sTableName' => 'oxvoucherseries',
            'sFieldName' => 'D3DISCOUNTID',
            'sType' => 'VARCHAR(32)',
            'blNull' => false,
            'sDefault' => false,
            'sComment' => 'd3articlevoucher',
            'sExtra' => '',
            'blMultilang' => false,
        ],
    ];

    // alle zu aktualisierenden Module, verwendet nicht onDeactivate-Handler
    protected $_aRefreshMetaModuleIds = ['d3articlevoucher'];
}
