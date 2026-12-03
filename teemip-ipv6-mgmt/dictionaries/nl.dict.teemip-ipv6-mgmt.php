<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//////////////////////////////////////////////////////////////////////
// Classes in 'teemip-ipv6-mgmt Module'
//////////////////////////////////////////////////////////////////////
//

//
// TeemIp specific attributes
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Core:AttributeIPv6Address' => 'IPv6-adres',
	'Core:AttributeIPv6Address+' => '',
));

//
// Class: IPv6Block
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv6Block' => 'IPv6-subnetblok',
	'Class:IPv6Block+' => '',
	'Class:IPv6Block/ComplementaryName' => '%1$s - %2$s',
	'Class:IPv6Block/Attribute:parent_id' => 'Bovenliggend blok',
	'Class:IPv6Block/Attribute:parent_id+' => '',
	'Class:IPv6Block/Attribute:parent_name' => 'Naam bovenliggend blok',
	'Class:IPv6Block/Attribute:parent_name+' => '',
	'Class:IPv6Block/Attribute:parent_origin' => 'Herkomst bovenliggend blok',
	'Class:IPv6Block/Attribute:parent_origin+' => '',
	'Class:IPv6Block/Attribute:firstip' => 'Eerste IP',
	'Class:IPv6Block/Attribute:firstip+' => 'Eerste IP-adres van het subnetblok',
	'Class:IPv6Block/Attribute:lastip' => 'Laatste IP',
	'Class:IPv6Block/Attribute:lastip+' => 'Laatste IP-adres van het subnetblok',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix' => 'Minimale grootte van IPv6-subnetblokken',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:48' => '/48',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:48+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:49' => '/49',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:49+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:50' => '/50',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:50+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:51' => '/51',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:51+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:52' => '/52',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:52+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:53' => '/53',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:53+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:54' => '/54',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:54+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:55' => '/55',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:55+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:56' => '/56',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:56+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:57' => '/57',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:57+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:58' => '/58',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:58+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:59' => '/59',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:59+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:60' => '/60',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:60+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:61' => '/61',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:61+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:62' => '/62',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:62+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:63' => '/63',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:63+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:64' => '/64',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_min_prefix/Value:64+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix' => 'Minimale grootte',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:48' => '/48',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:48+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:49' => '/49',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:49+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:50' => '/50',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:50+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:51' => '/51',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:51+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:52' => '/52',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:52+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:53' => '/53',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:53+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:54' => '/54',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:54+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:55' => '/55',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:55+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:56' => '/56',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:56+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:57' => '/57',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:57+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:58' => '/58',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:58+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:59' => '/59',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:59+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:60' => '/60',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:60+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:61' => '/61',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:61+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:62' => '/62',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:62+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:63' => '/63',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:63+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:64' => '/64',
	'Class:IPv6Block/Attribute:ipv6_block_min_prefix/Value:64+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_cidr_aligned' => 'IPv6-subnetblokken uitlijnen op CIDR',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_cidr_aligned+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_cidr_aligned/Value:bca_no' => 'Nee',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_cidr_aligned/Value:bca_no+' => '',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_cidr_aligned/Value:bca_yes' => 'Ja',
	'Class:IPv6Block/Attribute:ipconfig_ipv6_block_cidr_aligned/Value:bca_yes+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_cidr_aligned' => 'Blok uitlijnen op CIDR',
	'Class:IPv6Block/Attribute:ipv6_block_cidr_aligned+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_cidr_aligned/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPv6Block/Attribute:ipv6_block_cidr_aligned/Value:bca_no' => 'Nee',
	'Class:IPv6Block/Attribute:ipv6_block_cidr_aligned/Value:bca_no+' => '',
	'Class:IPv6Block/Attribute:ipv6_block_cidr_aligned/Value:bca_yes' => 'Ja',
	'Class:IPv6Block/Attribute:ipv6_block_cidr_aligned/Value:bca_yes+' => '',
));

//
// Class: IPv6Subnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv6Subnet' => 'IPv6-subnet',
	'Class:IPv6Subnet+' => '',
	'Class:IPv6Subnet/ComplementaryName' => '/%1$s - %2$s - %3$s',
	'Class:IPv6Subnet/Attribute:block_id' => 'Subnetblok',
	'Class:IPv6Subnet/Attribute:block_id+' => '',
	'Class:IPv6Subnet/Attribute:block_name' => 'Naam blok',
	'Class:IPv6Subnet/Attribute:block_name+' => '',
	'Class:IPv6Subnet/Attribute:ip' => 'Subnet-IP',
	'Class:IPv6Subnet/Attribute:ip+' => '',
	'Class:IPv6Subnet/Attribute:mask' => 'Masker',
	'Class:IPv6Subnet/Attribute:mask+' => '',
	'Class:IPv6Subnet/Attribute:mask/Value:64' => 'FFFF:FFFF:FFFF:FFFF:: - /64',
	'Class:IPv6Subnet/Attribute:mask/Value:65' => 'FFFF:FFFF:FFFF:FFFF:8000:: - /65',
	'Class:IPv6Subnet/Attribute:mask/Value:66' => 'FFFF:FFFF:FFFF:FFFF:C000:: - /66',
	'Class:IPv6Subnet/Attribute:mask/Value:67' => 'FFFF:FFFF:FFFF:FFFF:E000:: - /67',
	'Class:IPv6Subnet/Attribute:mask/Value:68' => 'FFFF:FFFF:FFFF:FFFF:F000:: - /68',
	'Class:IPv6Subnet/Attribute:mask/Value:69' => 'FFFF:FFFF:FFFF:FFFF:F800:: - /69',
	'Class:IPv6Subnet/Attribute:mask/Value:70' => 'FFFF:FFFF:FFFF:FFFF:FC00:: - /70',
	'Class:IPv6Subnet/Attribute:mask/Value:71' => 'FFFF:FFFF:FFFF:FFFF:FE00:: - /71',
	'Class:IPv6Subnet/Attribute:mask/Value:72' => 'FFFF:FFFF:FFFF:FFFF:FF00:: - /72',
	'Class:IPv6Subnet/Attribute:mask/Value:73' => 'FFFF:FFFF:FFFF:FFFF:FF80:: - /73',
	'Class:IPv6Subnet/Attribute:mask/Value:74' => 'FFFF:FFFF:FFFF:FFFF:FFC0:: - /74',
	'Class:IPv6Subnet/Attribute:mask/Value:75' => 'FFFF:FFFF:FFFF:FFFF:FFE0:: - /75',
	'Class:IPv6Subnet/Attribute:mask/Value:76' => 'FFFF:FFFF:FFFF:FFFF:FFF0:: - /76',
	'Class:IPv6Subnet/Attribute:mask/Value:77' => 'FFFF:FFFF:FFFF:FFFF:FFF8:: - /77',
	'Class:IPv6Subnet/Attribute:mask/Value:78' => 'FFFF:FFFF:FFFF:FFFF:FFFC:: - /78',
	'Class:IPv6Subnet/Attribute:mask/Value:79' => 'FFFF:FFFF:FFFF:FFFF:FFFE:: - /79',
	'Class:IPv6Subnet/Attribute:mask/Value:80' => 'FFFF:FFFF:FFFF:FFFF:FFFF:: - /80',
	'Class:IPv6Subnet/Attribute:mask/Value:81' => 'FFFF:FFFF:FFFF:FFFF:FFFF:8000:: - /81',
	'Class:IPv6Subnet/Attribute:mask/Value:82' => 'FFFF:FFFF:FFFF:FFFF:FFFF:C000:: - /82',
	'Class:IPv6Subnet/Attribute:mask/Value:83' => 'FFFF:FFFF:FFFF:FFFF:FFFF:E000:: - /83',
	'Class:IPv6Subnet/Attribute:mask/Value:84' => 'FFFF:FFFF:FFFF:FFFF:FFFF:F000:: - /84',
	'Class:IPv6Subnet/Attribute:mask/Value:85' => 'FFFF:FFFF:FFFF:FFFF:FFFF:F800:: - /85',
	'Class:IPv6Subnet/Attribute:mask/Value:86' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FC00:: - /86',
	'Class:IPv6Subnet/Attribute:mask/Value:87' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FE00:: - /87',
	'Class:IPv6Subnet/Attribute:mask/Value:88' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FF00:: - /88',
	'Class:IPv6Subnet/Attribute:mask/Value:89' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FF80:: - /89',
	'Class:IPv6Subnet/Attribute:mask/Value:90' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFC0:: - /90',
	'Class:IPv6Subnet/Attribute:mask/Value:91' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFE0:: - /91',
	'Class:IPv6Subnet/Attribute:mask/Value:92' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFF0:: - /92',
	'Class:IPv6Subnet/Attribute:mask/Value:93' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFF8:: - /93',
	'Class:IPv6Subnet/Attribute:mask/Value:94' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFC:: - /94',
	'Class:IPv6Subnet/Attribute:mask/Value:95' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFE:: - /95',
	'Class:IPv6Subnet/Attribute:mask/Value:96' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:: - /96',
	'Class:IPv6Subnet/Attribute:mask/Value:97' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:8000:0 - /97',
	'Class:IPv6Subnet/Attribute:mask/Value:98' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:C000:0 - /98',
	'Class:IPv6Subnet/Attribute:mask/Value:99' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:E000:0 - /99',
	'Class:IPv6Subnet/Attribute:mask/Value:100' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:F000:0 - /100',
	'Class:IPv6Subnet/Attribute:mask/Value:101' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:F800:0 - /101',
	'Class:IPv6Subnet/Attribute:mask/Value:102' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FC00:0 - /102',
	'Class:IPv6Subnet/Attribute:mask/Value:103' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FE00:0 - /103',
	'Class:IPv6Subnet/Attribute:mask/Value:104' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FF00:0 - /104',
	'Class:IPv6Subnet/Attribute:mask/Value:105' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FF80:0 - /105',
	'Class:IPv6Subnet/Attribute:mask/Value:106' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFC0:0 - /106',
	'Class:IPv6Subnet/Attribute:mask/Value:107' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFE0:0 - /107',
	'Class:IPv6Subnet/Attribute:mask/Value:108' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFF0:0 - /108',
	'Class:IPv6Subnet/Attribute:mask/Value:109' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFF8:0 - /109',
	'Class:IPv6Subnet/Attribute:mask/Value:110' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFC:0 - /110',
	'Class:IPv6Subnet/Attribute:mask/Value:111' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFE:0 - /111',
	'Class:IPv6Subnet/Attribute:mask/Value:112' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:0 - /112',
	'Class:IPv6Subnet/Attribute:mask/Value:113' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:8000 - /113',
	'Class:IPv6Subnet/Attribute:mask/Value:114' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:C000 - /114',
	'Class:IPv6Subnet/Attribute:mask/Value:115' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:E000 - /115',
	'Class:IPv6Subnet/Attribute:mask/Value:116' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:F000 - /116',
	'Class:IPv6Subnet/Attribute:mask/Value:117' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:F800 - /117',
	'Class:IPv6Subnet/Attribute:mask/Value:118' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FC00 - /118',
	'Class:IPv6Subnet/Attribute:mask/Value:119' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FE00 - /119',
	'Class:IPv6Subnet/Attribute:mask/Value:120' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FF00 - /120',
	'Class:IPv6Subnet/Attribute:mask/Value:121' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FF80 - /121',
	'Class:IPv6Subnet/Attribute:mask/Value:122' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFC0 - /122',
	'Class:IPv6Subnet/Attribute:mask/Value:123' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFE0 - /123',
	'Class:IPv6Subnet/Attribute:mask/Value:124' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFF0 - /124',
	'Class:IPv6Subnet/Attribute:mask/Value:125' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFF8 - /125',
	'Class:IPv6Subnet/Attribute:mask/Value:126' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFC - /126',
	'Class:IPv6Subnet/Attribute:mask/Value:127' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFE - /127',
	'Class:IPv6Subnet/Attribute:mask/Value:128' => 'FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF:FFFF - /128',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:64' => '/64',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:65' => '/65',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:66' => '/66',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:67' => '/67',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:68' => '/68',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:69' => '/69',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:70' => '/70',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:71' => '/71',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:72' => '/72',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:73' => '/73',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:74' => '/74',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:75' => '/75',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:76' => '/76',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:77' => '/77',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:78' => '/78',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:79' => '/79',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:80' => '/80',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:81' => '/81',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:82' => '/82',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:83' => '/83',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:84' => '/84',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:85' => '/85',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:86' => '/86',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:87' => '/87',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:88' => '/88',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:89' => '/89',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:90' => '/90',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:91' => '/91',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:92' => '/92',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:93' => '/93',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:94' => '/94',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:95' => '/95',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:96' => '/96',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:97' => '/97',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:98' => '/98',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:99' => '/99',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:100' => '100/',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:101' => '/101',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:102' => '/102',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:103' => '/103',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:104' => '/104',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:105' => '/105',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:106' => '/106',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:107' => '/107',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:108' => '/108',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:109' => '/109',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:110' => '/110',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:111' => '/111',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:112' => '/112',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:113' => '/113',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:114' => '/114',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:115' => '/115',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:116' => '/116',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:117' => '/117',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:118' => '/118',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:119' => '/119',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:120' => '/120',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:121' => '/121',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:122' => '/122',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:123' => '/123',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:124' => '/124',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:125' => '/125',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:126' => '/126',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:127' => '/127',
	'Class:IPv6Subnet/Attribute:mask/Value_cidr:128' => '/128',
	'Class:IPv6Subnet/Attribute:gatewayip' => 'Gateway-IP',
	'Class:IPv6Subnet/Attribute:gatewayip+' => '',
	'Class:IPv6Subnet/Attribute:lastip' => 'Laatste IP van het subnet',
	'Class:IPv6Subnet/Attribute:lastip+' => '',
	'Class:IPv6Subnet/Attribute:summary' => 'Samenvatting',
	'Class:IPv6Subnet/Attribute:ipconfig_ipv6_gateway_ip_format' => 'Standaardformaat gateway-IP',
	'Class:IPv6Subnet/Attribute:ipconfig_ipv6_gateway_ip_format+' => '',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format' => 'Formaat gateway-IP',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format+' => '',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format/Value:subnetip_plus_1' => 'Subnet-IP + 1',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format/Value:subnetip_plus_1+' => '',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format/Value:lastip' => 'Laatste IP van het subnet',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format/Value:lastip+' => '',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format/Value:free_setup' => 'Vrije toekenning',
	'Class:IPv6Subnet/Attribute:ipv6_gateway_ip_format/Value:free_setup+' => '',
));

//
// Class extensions for IPv6Subnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv6Subnet/Tab:ipregistered-count' => '%1$s gereserveerd, %2$s toegekend, %3$s vrijgegeven en %4$s niet toegewezen',
));

//
// Class: IPv6Range
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv6Range' => 'IPv6-bereik',
	'Class:IPv6Range+' => '',
	'Class:IPv6Range/ComplementaryName' => '%1$s - %2$s',
	'Class:IPv6Range/Attribute:subnet_id' => 'Subnet',
	'Class:IPv6Range/Attribute:subnet_id+' => 'IPv6-subnet',
	'Class:IPv6Range/Attribute:subnet_ip' => 'Subnet-IP',
	'Class:IPv6Range/Attribute:subnet_ip+' => '',
	'Class:IPv6Range/Attribute:firstip' => 'Eerste IP van het bereik',
	'Class:IPv6Range/Attribute:firstip+' => '',
	'Class:IPv6Range/Attribute:lastip' => 'Laatste IP van het bereik',
	'Class:IPv6Range/Attribute:lastip+' => '',
));

//
// Class: IPv6Address
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv6Address' => 'IPv6-adres',
	'Class:IPv6Address+' => '',
	'Class:IPv6Address/Attribute:subnet_id' => 'Subnet',
	'Class:IPv6Address/Attribute:subnet_id+' => 'IPv6-subnet',
	'Class:IPv6Address/Attribute:subnet_ip' => 'Subnet-IP',
	'Class:IPv6Address/Attribute:subnet_ip+' => '',
	'Class:IPv6Address/Attribute:range_id' => 'Bereik',
	'Class:IPv6Address/Attribute:range_id+' => 'IPv6-bereik',
	'Class:IPv6Address/Attribute:ip' => 'Adres',
	'Class:IPv6Address/Attribute:ip+' => 'IPv6-adres',
));

//
// Application Menu
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Menu:IPSpace:IPv6Objects' => 'IPv6-objecten',
	'Menu:IPSpace:IPv6Objects+' => 'IPv6-objecten',
	'Menu:Ipv6ShortCut' => 'IPv6-snelkoppelingen',
	'Menu:Ipv6ShortCut+' => 'Snelkoppeling die IPv6-objecten groepeert',
	'Menu:IPv6Block' => 'Subnetblokken',
	'Menu:IPv6Block+' => 'IPv6-subnetblokken',
	'Menu:IPv6Subnet' => 'Subnets',
	'Menu:IPv6Subnet+' => 'IPv6-subnets',
	'Menu:IPv6Subnet:Allocated' => 'Toegekende subnets',
	'Menu:IPv6Subnet:Allocated+' => 'Lijst van toegekende IPv6-subnets',
	'Menu:IPv6Range' => 'IP-bereiken',
	'Menu:IPv6Range+' => 'IPv6-bereiken',
	'Menu:IPv6Address' => 'IP-adressen',
	'Menu:IPv6Address+' => 'IPv6-adressen',

//
// Management of Subnet Blocks
//
	// Creation Management	
	'UI:IPManagement:Action:New:IPv6Block:NotIPv6' => 'De IP\'s zijn geen IPv6-adressen',

	// Display details of subnet blocks
	'UI:IPManagement:Action:Details:IPv6Block' => 'Details',
	'UI:IPManagement:Action:Details:IPv6Block+' => '',

	// Display list of subnet blocks
	'UI:IPManagement:Action:DisplayList:IPv6Block' => 'Lijst weergeven',
	'UI:IPManagement:Action:DisplayList:IPv6Block+' => '',
	'UI:IPManagement:Action:DisplayList:IPv6Block:PageTitle_Class' => 'IPv6-subnetblokken',
	'UI:IPManagement:Action:DisplayList:IPv6Block:Title_Class' => 'IPv6-subnetblokken',

	// Display tree of subnet blocks
	'UI:IPManagement:Action:DisplayTree:IPv6Block' => 'Boomstructuur weergeven',
	'UI:IPManagement:Action:DisplayTree:IPv6Block+' => '',
	'UI:IPManagement:Action:DisplayTree:IPv6Block:PageTitle_Class' => 'IPv6-subnetblokken',
	'UI:IPManagement:Action:DisplayTree:IPv6Block:Title_Class' => 'IPv6-subnetblokken',
	'UI:IPManagement:Action:DisplayTree:IPv6Block:OrgName' => 'Organisatie %1$s',

	// Shrink action on subnet blocks
	'UI:IPManagement:Action:Shrink:IPv6Block' => 'Verkleinen',
	'UI:IPManagement:Action:Shrink:IPv6Block+' => '',
	'UI:IPManagement:Action:Shrink:IPv6Block:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Shrink:IPv6Block:Summary+' => '',
	'UI:IPManagement:Action:Shrink:IPv6Block:PageTitle_Object_Class' => '%1$s - %2$s verkleinen',
	'UI:IPManagement:Action:Shrink:IPv6Block:Title_Class_Object' => '%1$s verkleinen: %2$s',
	'UI:IPManagement:Action:Shrink:IPv6Block:NewFirstIP' => 'Nieuw eerste IP van het blok:',
	'UI:IPManagement:Action:Shrink:IPv6Block:NewLastIP' => 'Nieuw laatste IP van het blok:',
	'UI:IPManagement:Action:Shrink:IPv6Block:IsDelegated' => 'Dit blok is gedelegeerd en kan daarom niet verkleind worden!',
	'UI:IPManagement:Action:Shrink:IPv6Block:CannotBeShrunk' => 'Het blok kan niet verkleind worden: %1$s',
	'UI:IPManagement:Action:Shrink:IPv6Block:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan /%1$s!',
	'UI:IPManagement:Action:Shrink:IPv6Block:Done' => '%1$s %2$s is verkleind.',

	// Split action on subnet blocks
	'UI:IPManagement:Action:Split:IPv6Block' => 'Splitsen',
	'UI:IPManagement:Action:Split:IPv6Block+' => '',
	'UI:IPManagement:Action:Split:IPv6Block:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Split:IPv6Block:Summary+' => '',
	'UI:IPManagement:Action:Split:IPv6Block:PageTitle_Object_Class' => '%1$s - %2$s splitsen',
	'UI:IPManagement:Action:Split:IPv6Block:Title_Class_Object' => '%1$s splitsen: %2$s',
	'UI:IPManagement:Action:Split:IPv6Block:At' => 'Eerste IP van het nieuwe subnetblok:',
	'UI:IPManagement:Action:Split:IPv6Block:NameNewBlock' => 'Naam van het nieuwe subnetblok:',
	'UI:IPManagement:Action:Split:IPv6Block:IsDelegated' => 'Dit blok is gedelegeerd en kan daarom niet gesplitst worden!',
	'UI:IPManagement:Action:Split:IPv6Block:CannotBeSplit' => 'Het blok kan niet gesplitst worden: %1$s',
	'UI:IPManagement:Action:Split:IPv6Block:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan /%1$s!',
	'UI:IPManagement:Action:Split:IPv6Block:Done' => '%1$s %2$s is gesplitst.',

	// Expand action on subnet blocks
	'UI:IPManagement:Action:Expand:IPv6Block' => 'Uitbreiden',
	'UI:IPManagement:Action:Expand:IPv6Block+' => '',
	'UI:IPManagement:Action:Expand:IPv6Block:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Expand:IPv6Block:Summary+' => '',
	'UI:IPManagement:Action:Expand:IPv6Block:PageTitle_Object_Class' => '%1$s - %2$s uitbreiden',
	'UI:IPManagement:Action:Expand:IPv6Block:Title_Class_Object' => '%1$s uitbreiden: %2$s',
	'UI:IPManagement:Action:Expand:IPv6Block:NewFirstIP' => 'Nieuw eerste IP van het blok:',
	'UI:IPManagement:Action:Expand:IPv6Block:NewLastIP' => 'Nieuw laatste IP van het blok:',
	'UI:IPManagement:Action:Expand:IPv6Block:IsDelegated' => 'Dit blok is gedelegeerd en kan daarom niet uitgebreid worden!',
	'UI:IPManagement:Action:Expand:IPv6Block:CannotBeExpanded' => 'Het blok kan niet uitgebreid worden: %1$s',
	'UI:IPManagement:Action:Expand:IPv6Block:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan /%1$s!',
	'UI:IPManagement:Action:Expand:IPv6Block:Done' => '%1$s %2$s is uitgebreid.',

	// List space action on subnet blocks 
	'UI:IPManagement:Action:ListSpace:IPv6Block' => 'Ruimte weergeven',
	'UI:IPManagement:Action:ListSpace:IPv6Block:PageTitle_Object_Class' => '%1$s - Ruimte',
	'UI:IPManagement:Action:ListSpace:IPv6Block:Title_Class_Object' => 'Gevonden ruimte binnen %1$s: %2$s',
	'UI:IPManagement:Action:ListSpace:IPv6Block:FreeSpace' => 'Vrij [%1$s - %2$s] - %3$.2e IP\'s - %4$.2f %%',
	'UI:IPManagement:Action:ListSpace:IPv6Block:FreeSpaceNoPercent' => 'Vrij [%1$s - %2$s] - %3$.2e IP\'s',

	// Find Space action on subnet blocks
	'UI:IPManagement:Action:FindSpace:IPv6Block' => 'Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv6Block:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv6Block:Title_Class_Object' => 'Ruimte zoeken binnen %1$s: %2$s',
	'UI:IPManagement:Action:FindSpace:IPv6Block:SizeOfSpace' => 'Grootte van de te zoeken ruimte:',
	'UI:IPManagement:Action:FindSpace:IPv6Block:MaxNumberOfOffers' => 'Maximaal aantal voorstellen:',

	// Do find Space action on subnet blocks
	'UI:IPManagement:Action:DoFindSpace:IPv6Block' => 'Gevonden ruimte',
	'UI:IPManagement:Action:DoFindSpace:IPv6Block:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:DoFindSpace:IPv6Block:Title_Class_Object' => 'Ruimte binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoFindSpace:IPv6Block:Summary' => 'Eerste %1$s /%2$s binnen het blok',
	'UI:IPManagement:Action:DoFindSpace:IPv6Block:CreateAsBlock' => 'Aanmaken als onderliggend blok',
	'UI:IPManagement:Action:DoFindSpace:IPv6Block:CreateAsSubnet' => 'Aanmaken als subnet',

	// Delegate action on subnet blocks
	'UI:IPManagement:Action:Delegate:IPv6Block' => 'Delegeren',
	'UI:IPManagement:Action:Delegate:IPv6Block:PageTitle_Object_Class' => '%1$s - Delegeren',
	'UI:IPManagement:Action:Delegate:IPv6Block:Title_Class_Object' => '%1$s %2$s delegeren aan onderliggende organisatie',
	'UI:IPManagement:Action:Delegate:IPv6Block:ChildBlock' => 'Onderliggende organisatie waaraan het blok gedelegeerd wordt:',
	'UI:IPManagement:Action:Delegate:IPv6Block:NoChildOrg' => 'De organisatie van het blok heeft geen onderliggende organisaties, het blok kan daarom niet gedelegeerd worden!',
	'UI:IPManagement:Action:Delegate:IPv6Block:CannotBeDelegated' => 'Het blok kan niet gedelegeerd worden: %1$s',
	'UI:IPManagement:Action:Delegate:IPv6Block:Done' => '%1$s %2$s is gedelegeerd.',

	// Undelegate action on subnet blocks
	'UI:IPManagement:Action:Undelegate:IPv6Block:CannotBeUndelegated' => 'De delegatie van het blok kan niet ingetrokken worden: %1$s',
	'UI:IPManagement:Action:Undelegate:IPv6Block' => 'Delegatie intrekken',
	'UI:IPManagement:Action:Undelegate:IPv6Block:PageTitle_Object_Class' => '%1$s - Delegatie intrekken',
	'UI:IPManagement:Action:Undelegate:IPv6Block:Done' => 'De delegatie van %1$s %2$s is ingetrokken.',

//
// Management of Subnets
//
	// Operations on subnets
	'UI:IPManagement:Action:xxx:IPv6Subnet:OperationNotAllowed' => 'Deze bewerking is niet toegestaan op IPv6-subnets!',

	// Display details of subnet
	'UI:IPManagement:Action:Details:IPv6Subnet' => 'Details',
	'UI:IPManagement:Action:Details:IPv6Subnet+' => '',

	// Display list of subnets
	'UI:IPManagement:Action:DisplayList:IPv6Subnet' => 'Lijst weergeven',
	'UI:IPManagement:Action:DisplayList:IPv6Subnet+' => '',
	'UI:IPManagement:Action:DisplayList:IPv6Subnet:PageTitle_Class' => 'IPv6-subnets',
	'UI:IPManagement:Action:DisplayList:IPv6Subnet:Title_Class' => 'IPv6-subnets',

	// Display tree of subnets
	'UI:IPManagement:Action:DisplayTree:IPv6Subnet' => 'Boomstructuur weergeven',
	'UI:IPManagement:Action:DisplayTree:IPv6Subnet+' => '',
	'UI:IPManagement:Action:DisplayTree:IPv6Subnet:PageTitle_Class' => 'IPv6-subnets',
	'UI:IPManagement:Action:DisplayTree:IPv6Subnet:Title_Class' => 'IPv6-subnets',
	'UI:IPManagement:Action:DisplayTree:IPv6Subnet:OrgName' => 'Organisatie %1$s',

	// Find space action on subnets 
	'UI:IPManagement:Action:FindSpace:IPv6Subnet' => 'Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv6Subnet:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv6Subnet:Title_Class_Object' => 'IP-ruimte zoeken binnen %1$s: %2$s',
	'UI:IPManagement:Action:FindSpace:IPv6Subnet:SizeTooSmall' => 'Het subnet is te klein om er ruimte in te zoeken. Annuleer de actie!',
	'UI:IPManagement:Action:FindSpace:IPv6Subnet:SizeOfRange' => 'Grootte van de te zoeken ruimte:',
	'UI:IPManagement:Action:FindSpace:IPv6Subnet:MaxNumberOfOffers' => 'Maximaal aantal voorstellen:',

	// Do find Space action on subnet
	'UI:IPManagement:Action:DoFindSpace:IPv6Subnet' => 'Gevonden ruimte',
	'UI:IPManagement:Action:DoFindSpace:IPv6Subnet:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:DoFindSpace:IPv6Subnet:Title_Class_Object' => 'Ruimte binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoFindSpace:IPv6Subnet:Summary' => 'Eerste %1$s vrije bereiken van %2$s IP\'s binnen het subnet',
	'UI:IPManagement:Action:DoFindSpace:IPv6Subnet:RangeTooBig' => 'De gevraagde ruimte past niet binnen het subnet. Probeer een lagere waarde.',
	'UI:IPManagement:Action:DoFindSpace:IPv6Subnet:CreateAsRange' => 'Aanmaken als IPv6-bereik',

	// List IPs action on subnets 
	'UI:IPManagement:Action:ListIps:IPv6Subnet' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:ListIps:IPv6Subnet:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:ListIps:IPv6Subnet:Title_Class_Object' => 'Lijst van IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:ListIps:IPv6Subnet:Subtitle_ListRange' => 'Het subnet is te groot om alle IP\'s in één keer weer te geven. Selecteer een bereik om weer te geven:',
	'UI:IPManagement:Action:ListIps:IPv6Subnet:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:ListIps:IPv6Subnet:LastIP' => 'Laatste IP van de lijst',

	// Do list IPs action on subnet
	'UI:IPManagement:Action:DoListIps:IPv6Subnet' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:DoListIps:IPv6Subnet:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:DoListIps:IPv6Subnet:Title_Class_Object' => 'Gedeeltelijke lijst van IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoListIps:IPv6Subnet:CannotBeListed' => 'De IP\'s kunnen niet weergegeven worden: %1$s',
	'UI:IPManagement:Action:DoListIps:IPv6Subnet:FirstIPOutOfSubnet' => 'Het eerste IP ligt buiten het subnet',
	'UI:IPManagement:Action:DoListIps:IPv6Subnet:LastIPOutOfSubnet' => 'Het laatste IP ligt buiten het subnet',
	'UI:IPManagement:Action:DoListIps:IPv6Subnet:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

	// CSV Export action on subnets
	'UI:IPManagement:Action:CsvExportIps:IPv6Subnet' => 'IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:CsvExportIps:IPv6Subnet:PageTitle_Object_Class' => '%1$s - %2$s IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:CsvExportIps:IPv6Subnet:Title_Class_Object' => 'CSV-export van de IP\'s van %1$s: %2$s',
	'UI:IPManagement:Action:CsvExportIps:IPv6Subnet:Subtitle_ListRange' => 'Het subnet is te groot om alle IP\'s in één keer te exporteren. Selecteer een bereik om te exporteren:',
	'UI:IPManagement:Action:CsvExportIps:IPv6Subnet:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:CsvExportIps:IPv6Subnet:LastIP' => 'Laatste IP van de lijst',

	// Do CSV export IPs action on subnet
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Subnet' => 'IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Subnet:PageTitle_Object_Class' => '%1$s - %2$s IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Subnet:Title_Class_Object' => 'Gedeeltelijke CSV-export van de IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Subnet:CannotBeListed' => 'De IP\'s kunnen niet weergegeven worden: %1$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Subnet:FirstIPOutOfSubnet' => 'Het eerste IP ligt buiten het subnet',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Subnet:LastIPOutOfSubnet' => 'Het laatste IP ligt buiten het subnet',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Subnet:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

	// Subnet calculator
	'UI:IPManagement:Action:Calculator:IPv6Subnet' => 'Subnetrekenmachine',
	'UI:IPManagement:Action:Calculator:IPv6Subnet:PageTitle_Object_Class' => 'Rekenmachine %2$s',
	'UI:IPManagement:Action:Calculator:IPv6Subnet:Title_Class_Object' => 'Rekenmachine voor %1$s',
	'UI:IPManagement:Action:Calculator:IPv6Subnet:IP' => 'IP-adres',
	'UI:IPManagement:Action:Calculator:IPv6Subnet:Prefix' => 'Prefix',

	// Do Subnet calculator
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet' => 'Subnetrekenmachine',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:PageTitle_Object_Class' => 'Rekenmachine %2$s',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:Title_Class_Object' => '%1$s - Resultaat van de rekenmachine',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:CompressedIP' => 'IP-adres - Gecomprimeerd formaat',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:CanonicalIP' => 'IP-adres - Canoniek formaat',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:Prefix' => 'Prefix',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:PrefixMask' => 'Prefixmasker',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:NetworkIP' => 'Subnet-IP',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:LastIP' => 'Laatste IP',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:IPNumber' => 'Aantal IP\'s',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:PreviousSubnet' => 'Vorig subnet-IP',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:PreviousSubnet:NA' => 'Niet van toepassing',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:NextSubnet' => 'Volgend subnet-IP',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:NextSubnet:NA' => 'Niet van toepassing',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:CannotRun' => 'De subnetrekenmachine kan niet uitgevoerd worden: %1$s',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:EnterPrefix' => 'Voer een prefix in!',
	'UI:IPManagement:Action:DoCalculator:IPv6Subnet:WrongPrefix' => 'De prefix is ongeldig!',

//
// Management of IP ranges
//
	// Display details of IP Range
	'UI:IPManagement:Action:Details:IPv6Range' => 'Details',
	'UI:IPManagement:Action:Details:IPv6Range+' => '',

	// List IPs action on IP Ranges 
	'UI:IPManagement:Action:ListIps:IPv6Range' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:ListIps:IPv6Range:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:ListIps:IPv6Range:Title_Class_Object' => 'IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:ListIps:IPv6Range:Subtitle_ListRange' => 'Het bereik is te groot om alle IP\'s in één keer weer te geven. Selecteer een deelbereik om weer te geven:',
	'UI:IPManagement:Action:ListIps:IPv6Range:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:ListIps:IPv6Range:LastIP' => 'Laatste IP van de lijst',

	// Do list IPs action on IP Ranges 
	'UI:IPManagement:Action:DoListIps:IPv6Range' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:DoListIps:IPv6Range:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:DoListIps:IPv6Range:Title_Class_Object' => 'Gedeeltelijke lijst van IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoListIps:IPv6Range:CannotBeListed' => 'Het bereik kan niet weergegeven worden: %1$s',
	'UI:IPManagement:Action:DoListIps:IPv6Range:FirstIPOutOfRange' => 'Het eerste IP ligt buiten het bereik',
	'UI:IPManagement:Action:DoListIps:IPv6Range:LastIPOutOfRange' => 'Het laatste IP ligt buiten het bereik',
	'UI:IPManagement:Action:DoListIps:IPv6Range:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

	// CSV Export action on IP Ranges
	'UI:IPManagement:Action:CsvExportIps:IPv6Range' => 'CSV-export van IP\'s',
	'UI:IPManagement:Action:CsvExportIps:IPv6Range:PageTitle_Object_Class' => '%1$s - %2$s CSV-export van IP\'s',
	'UI:IPManagement:Action:CsvExportIps:IPv6Range:Title_Class_Object' => 'CSV-export van de IP\'s van %1$s: %2$s',
	'UI:IPManagement:Action:CsvExportIps:IPv6Range:Subtitle_ListRange' => 'Het bereik is te groot om alle IP\'s in één keer te exporteren. Selecteer een deelbereik om te exporteren:',
	'UI:IPManagement:Action:CsvExportIps:IPv6Range:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:CsvExportIps:IPv6Range:LastIP' => 'Laatste IP van de lijst',

	// Do CSV Export IPs action on IP Ranges
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Range' => 'IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Range:PageTitle_Object_Class' => '%1$s - %2$s CSV-export van IP\'s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Range:Title_Class_Object' => 'Gedeeltelijke CSV-export van de IP\'s van %1$s: %2$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Range:CannotBeListed' => 'Het bereik kan niet geëxporteerd worden: %1$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Range:FirstIPOutOfRange' => 'Het eerste IP ligt buiten het bereik',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Range:LastIPOutOfRange' => 'Het laatste IP ligt buiten het bereik',
	'UI:IPManagement:Action:DoCsvExportIps:IPv6Range:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

//
// Management of IPs
//
	// Allocation to CI / Unallocation from CI
	'UI:IPManagement:Action:Allocate:IPv6Address' => 'Adres toekennen aan CI',
	'UI:IPManagement:Action:Allocate:IPv6Address:PageTitle_Object_Class' => 'IP toekennen',
	'UI:IPManagement:Action:Allocate:IPv6Address:Title_Class_Object' => '%1$s %2$s toekennen aan CI',
	'UI:IPManagement:Action:Allocate:IPv6Address:CannotAllocateCI' => 'Kan het CI niet aan het IP toekennen: %1$s',
	'UI:IPManagement:Action:Allocate:IPv6Address:Done' => '%1$s %2$s is toegekend.',
	'UI:IPManagement:Action:Allocate:IPv6Address:IPAlreadyAllocated' => 'Het adres is al toegekend!',
	'UI:IPManagement:Action:Unallocate:IPv6Address:PageTitle_Object_Class' => 'Toekenning van IP opheffen',
	'UI:IPManagement:Action:Unallocate:IPv6Address:Done' => 'De toekenning van %1$s %2$s is opgeheven.',
	'UI:IPManagement:Action:UnAllocate:IPv6Address:IPNotAllocated' => 'Het adres is niet toegekend!',
));
