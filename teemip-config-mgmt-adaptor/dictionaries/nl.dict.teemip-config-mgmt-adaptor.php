<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//
// Class: ConnectableCI
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:ConnectableCI/Tab:ipaddresses_list' => 'IP\'s van interfaces',
	'Class:ConnectableCI/Tab:ipaddresses_list+' => 'Lijst van alle IP-adressen die gehost worden door alle fysieke interfaces gekoppeld aan het CI',
));

//
// Class: DatacenterDevice
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DatacenterDevice/Attribute:managementip_id' => 'Management-IP',
	'Class:DatacenterDevice/Attribute:managementip_id+' => '',
	'Class:DatacenterDevice/Attribute:managementip_name' => 'Naam management-IP',
	'Class:DatacenterDevice/Attribute:managementip_name+' => '',
));

//
// Class: NetworkInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NetworkInterface:baseinfo' => 'Algemene informatie',
	'Class:NetworkInterface:wiringinfo' => 'Bekabelingsinformatie',
	'Class:NetworkInterface:moreinfo' => 'Meer informatie',
	'Class:NetworkInterface/Attribute:operational_status' => 'Operationele status',
	'Class:NetworkInterface/Attribute:operational_status+' => 'Berekend op basis van de status van de onderliggende klassen',
	'Class:NetworkInterface/Attribute:operational_status/Value:active' => 'Actief',
	'Class:NetworkInterface/Attribute:operational_status/Value:active+' => '',
	'Class:NetworkInterface/Attribute:operational_status/Value:inactive' => 'Inactief',
	'Class:NetworkInterface/Attribute:operational_status/Value:inactive+' => '',
));

//
// Class: IPInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:IPInterface:l1info' => 'Laag 1-informatie',
    'Class:IPInterface:l2info' => 'Laag 2-informatie',
    'Class:IPInterface:l3info' => 'Laag 3-informatie',
	'Class:IPInterface/Attribute:ip_list' => 'IP-adressen',
	'Class:IPInterface/Attribute:ip_list+' => '',
));

//
// Class: PhysicalInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:PhysicalInterface/Attribute:vrfs_list' => 'VRF\'s',
	'Class:PhysicalInterface/Attribute:vrfs_list+' => '',
	'Class:PhysicalInterface/Attribute:status' => 'Status',
	'Class:PhysicalInterface/Attribute:status+' => '',
	'Class:PhysicalInterface/Attribute:status/Value:stock' => 'Voorraad',
	'Class:PhysicalInterface/Attribute:status/Value:stock+' => '',
	'Class:PhysicalInterface/Attribute:status/Value:active' => 'Actief',
	'Class:PhysicalInterface/Attribute:status/Value:active+' => '',
	'Class:PhysicalInterface/Attribute:status/Value:inactive' => 'Inactief',
	'Class:PhysicalInterface/Attribute:status/Value:inactive+' => '',
	'Class:PhysicalInterface/Attribute:status/Value:obsolete' => 'Verouderd',
	'Class:PhysicalInterface/Attribute:status/Value:obsolete+' => '',
    'Class:PhysicalInterface/Attribute:org_id' => 'Organisatie',
    'Class:PhysicalInterface/Attribute:org_id+' => 'Organisatie waartoe het koppelbare CI behoort',
    'Class:PhysicalInterface/Attribute:location_id' => 'Locatie',
    'Class:PhysicalInterface/Attribute:location_id+' => 'Locatie waartoe het koppelbare CI behoort',
));

//
// Class: VLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VLAN/Tab:ipaddresses_list' => 'IP\'s van interfaces',
	'Class:VLAN/Tab:ipaddresses_list+' => 'Lijst van alle IP-adressen die gehost worden door alle IP-interfaces gekoppeld aan het CI',
));

//
// Class: lnkPhysicalInterfaceToVLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:mode' => 'Modus',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:mode+' => 'Modus tagged of untagged',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:mode/Value:tagged' => 'Tagged',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:mode/Value:tagged+' => '',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:mode/Value:untagged' => 'Untagged',
	'Class:lnkPhysicalInterfaceToVLAN/Attribute:mode/Value:untagged+' => '',
));
