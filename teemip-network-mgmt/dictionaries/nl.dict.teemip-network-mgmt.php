<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//////////////////////////////////////////////////////////////////////
// Classes in 'Teemip-Network-Mgmt Module'
//////////////////////////////////////////////////////////////////////
//

//
// Class: DNSObject
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:DNSObject' => 'DNS-object',
	'Class:DNSObject+' => '',
	'Class:DNSObject/Attribute:finalclass' => 'Subklasse',
	'Class:DNSObject/Attribute:finalclass+' => 'Naam van de uiteindelijke klasse',
	'Class:DNSObject/Attribute:org_id' => 'Organisatie',
	'Class:DNSObject/Attribute:org_id+' => '',
	'Class:DNSObject/Attribute:org_name' => 'Naam organisatie',
	'Class:DNSObject/Attribute:org_name+' => '',
	'Class:DNSObject/Attribute:name' => 'Naam DNS-object',
	'Class:DNSObject/Attribute:name+' => '',
	'Class:DNSObject/Attribute:comment' => 'Omschrijving',
	'Class:DNSObject/Attribute:comment+' => '',
));

//
// Class: Domain
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Domain' => 'Domein',
	'Class:Domain+' => 'DNS-domein',
	'Class:Domain:baseinfo' => 'Algemene informatie',
	'Class:Domain:admininfo' => 'Administratieve informatie',
	'Class:Domain:DelegatedToChild' => '<delegation_highlight>Gedelegeerd aan organisatie: </delegation_highlight>%1$s',
	'Class:Domain:DelegatedFromParent' => '<delegation_highlight>Gedelegeerd door organisatie: </delegation_highlight>%1$s',
	'Class:Domain/Attribute:name' => 'Naam',
	'Class:Domain/Attribute:name+' => '',
	'Class:Domain/Attribute:parent_org_id' => 'Gedelegeerd door',
	'Class:Domain/Attribute:parent_org_id+' => 'Organisatie die het domein heeft gedelegeerd',
	'Class:Domain/Attribute:parent_org_name' => 'Naam delegerende organisatie',
	'Class:Domain/Attribute:parent_org_name+' => 'Naam van de organisatie die het domein heeft gedelegeerd',
	'Class:Domain/Attribute:parent_id' => 'Bovenliggend domein',
	'Class:Domain/Attribute:parent_id+' => '',
	'Class:Domain/Attribute:parent_name' => 'Naam bovenliggend domein',
	'Class:Domain/Attribute:parent_name+' => '',
	'Class:Domain/Attribute:requestor_id' => 'Aanvrager',
	'Class:Domain/Attribute:requestor_id+' => '',
	'Class:Domain/Attribute:requestor_name' => 'Naam aanvrager',
	'Class:Domain/Attribute:requestor_name+' => '',
	'Class:Domain/Attribute:release_date' => 'Vrijgavedatum',
	'Class:Domain/Attribute:release_date+' => 'Datum waarop het domein is vrijgegeven en niet meer in gebruik is.',
	'Class:Domain/Attribute:registrar_id' => 'Internetregistrar',
	'Class:Domain/Attribute:registrar_id+' => 'Organisatie die verantwoordelijk is voor de toekenning van domeinnamen.',
	'Class:Domain/Attribute:registrar_name' => 'Naam internetregistrar',
	'Class:Domain/Attribute:registrar_name+' => '',
	'Class:Domain/Attribute:validity_start' => 'Startdatum',
	'Class:Domain/Attribute:validity_start+' => 'Datum vanaf wanneer het domein geldig is.',
	'Class:Domain/Attribute:validity_end' => 'Einddatum',
	'Class:Domain/Attribute:validity_end+' => 'Datum vanaf wanneer het domein niet meer geldig is.',
	'Class:Domain/Attribute:renewal' => 'Verlenging',
	'Class:Domain/Attribute:renewal+' => 'Verlengingsmethode',
	'Class:Domain/Attribute:renewal/Value:na' => 'Niet van toepassing',
	'Class:Domain/Attribute:renewal/Value:manual' => 'Handmatig',
	'Class:Domain/Attribute:renewal/Value:automatic' => 'Automatisch',
));

//
// Class extensions for Domain
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Domain/Tab:hosts' => 'Hosts',
	'Class:Domain/Tab:hosts+' => 'Hosts die tot het domein behoren',
	'Class:Domain/Tab:hosts/List0' => 'Hosts die tot het domein en zijn onderliggende domeinen behoren',
	'Class:Domain/Tab:hosts/SelectList0' => 'Toon hosts die tot het domein en zijn onderliggende domeinen behoren',
	'Class:Domain/Tab:hosts/List1' => 'Alleen hosts die rechtstreeks aan het domein gekoppeld zijn',
	'Class:Domain/Tab:hosts/SelectList1' => 'Toon alleen hosts die rechtstreeks aan het domein gekoppeld zijn',
	'Class:Domain/Tab:hosts/List2' => 'Alleen hosts die aan onderliggende domeinen gekoppeld zijn',
	'Class:Domain/Tab:hosts/SelectList2' => 'Toon alleen hosts die aan onderliggende domeinen gekoppeld zijn',
	'Class:Domain/Tab:hosts/SelectList' => 'Weergave wijzigen',
	'Class:Domain/Tab:child_domain' => 'Onderliggende domeinen',
	'Class:Domain/Tab:child_domain+' => 'Domeinen die direct of indirect gekoppeld zijn',
	'Class:Domain/Tab:zones_list' => 'Gerelateerde zones',
	'Class:Domain/Tab:zones_list+' => 'Zones die gerelateerd zijn aan het huidige domein',
));

//
// Class: WANLink
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:WANLink' => 'WAN-verbinding',
	'Class:WANLink+' => 'Wide Area Network-verbinding',
	'Class:WANLink:baseinfo' => 'Algemene informatie',
	'Class:WANLink:networkinfo' => 'Netwerkinformatie',
	'Class:WANLink:admininfo' => 'Administratieve informatie',
	'Class:WANLink:locationinfo' => 'Locaties',
	'Class:WANLink:dateinfo' => 'Datuminformatie',
	'Class:WANLink/Attribute:type_id' => 'Type',
	'Class:WANLink/Attribute:type_id+' => '',
	'Class:WANLink/Attribute:type_name' => 'Naam type',
	'Class:WANLink/Attribute:type_name+' => '',
	'Class:WANLink/Attribute:rate' => 'Snelheid',
	'Class:WANLink/Attribute:rate+' => '',
	'Class:WANLink/Attribute:burst_rate' => 'Burstsnelheid',
	'Class:WANLink/Attribute:burst_rate+' => '',
	'Class:WANLink/Attribute:underlying_rate' => 'Onderliggende snelheid',
	'Class:WANLink/Attribute:underlying_rate+' => '',
	'Class:WANLink/Attribute:status' => 'Status',
	'Class:WANLink/Attribute:status+' => '',
	'Class:WANLink/Attribute:status/Value:implementation' => 'Implementatie',
	'Class:WANLink/Attribute:status/Value:implementation+' => '',
	'Class:WANLink/Attribute:status/Value:production' => 'Productie',
	'Class:WANLink/Attribute:status/Value:production+' => '',
	'Class:WANLink/Attribute:status/Value:obsolete' => 'Verouderd',
	'Class:WANLink/Attribute:status/Value:obsolete+' => '',
	'Class:WANLink/Attribute:status/Value:stock' => 'Voorraad',
	'Class:WANLink/Attribute:status/Value:stock+' => '',
	'Class:WANLink/Attribute:location_id1' => 'Locatie #1',
	'Class:WANLink/Attribute:location_id1+' => 'Locatie aan het ene uiteinde van de verbinding',
	'Class:WANLink/Attribute:location_name1' => 'Naam locatie #1',
	'Class:WANLink/Attribute:location_name1+' => '',
	'Class:WANLink/Attribute:location_id2' => 'Locatie #2',
	'Class:WANLink/Attribute:location_id2+' => 'Locatie aan het andere uiteinde van de verbinding',
	'Class:WANLink/Attribute:location_name2' => 'Naam locatie #2',
	'Class:WANLink/Attribute:location_name2+' => '',
	'Class:WANLink/Attribute:carrier_id' => 'Carrier',
	'Class:WANLink/Attribute:carrier_id+' => '',
	'Class:WANLink/Attribute:carrier_name' => 'Naam carrier',
	'Class:WANLink/Attribute:carrier_name+' => '',
	'Class:WANLink/Attribute:carrier_reference' => 'Referentie carrier',
	'Class:WANLink/Attribute:carrier_reference+' => '',
	'Class:WANLink/Attribute:internal_reference' => 'Interne referentie',
	'Class:WANLink/Attribute:internal_reference+' => '',
	'Class:WANLink/Attribute:networkinterface_id1' => 'Netwerkinterface #1',
	'Class:WANLink/Attribute:networkinterface_id1+' => 'Netwerkinterface op locatie #1',
	'Class:WANLink/Attribute:networkinterface_name1' => 'Naam netwerkinterface #1',
	'Class:WANLink/Attribute:networkinterface_name1+' => '',
	'Class:WANLink/Attribute:networkinterface_id2' => 'Netwerkinterface #2',
	'Class:WANLink/Attribute:networkinterface_id2+' => 'Netwerkinterface op locatie #2',
	'Class:WANLink/Attribute:networkinterface_name2' => 'Naam netwerkinterface #2',
	'Class:WANLink/Attribute:networkinterface_name2+' => '',
	'Class:WANLink/Attribute:purchase_date' => 'Besteldatum',
	'Class:WANLink/Attribute:purchase_date+' => '',
	'Class:WANLink/Attribute:renewal_date' => 'Verlengingsdatum',
	'Class:WANLink/Attribute:renewal_date+' => '',
	'Class:WANLink/Attribute:decommissioning_date' => 'Datum buitengebruikstelling',
	'Class:WANLink/Attribute:decommissioning_date+' => '',
));

//
// Class: WANType
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:WANType' => 'WAN-type',
	'Class:WANType+' => '',
	'Class:WANType/Attribute:description' => 'Omschrijving',
	'Class:WANType/Attribute:description+' => '',
));

//
// Class: ASNumber
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:ASNumber' => 'AS-nummer',
	'Class:ASNumber+' => 'Autonomous System-nummer',
	'Class:ASNumber:baseinfo' => 'Algemene informatie',
	'Class:ASNumber:admininfo' => 'Administratieve informatie',
    'Class:ASNumber/Attribute:asnumberrange_id' => 'Reeks',
    'Class:ASNumber/Attribute:asnumberrange_id+' => 'AS-nummerreeks waartoe het nummer behoort',
	'Class:ASNumber/Attribute:number' => 'Nummer',
	'Class:ASNumber/Attribute:number+' => '',
    'Class:ASNumber/Attribute:org_id+' => 'De entiteit waaraan het nummer is toegewezen',
	'Class:ASNumber/Attribute:registrar_id' => 'Registrar',
	'Class:ASNumber/Attribute:registrar_id+' => 'De instantie die verantwoordelijk is voor de toekenning van dit AS-nummer',
	'Class:ASNumber/Attribute:registrar_name' => 'Naam registrar',
	'Class:ASNumber/Attribute:registrar_name+' => '',
	'Class:ASNumber/Attribute:whois' => 'Whois',
	'Class:ASNumber/Attribute:whois+' => 'URL naar de whois-informatie van de registrar',
	'Class:ASNumber/Attribute:move2production' => 'Registratiedatum',
	'Class:ASNumber/Attribute:move2production+' => 'Datum waarop het AS is geregistreerd.',
	'Class:ASNumber/Attribute:validity_end' => 'Einddatum',
	'Class:ASNumber/Attribute:validity_end+' => 'Datum vanaf wanneer het AS niet meer geldig is.',
	'Class:ASNumber/Attribute:renewal_date' => 'Verlengingsdatum',
	'Class:ASNumber/Attribute:renewal_date+' => 'Datum waarop het AS is verlengd',
    'Class:ASNumber/Attribute:locations_list' => 'Locaties',
    'Class:ASNumber/Attribute:locations_list+' => 'Locaties waar het AS-nummer is uitgerold',
));

//
// Class: lnkASNumberToLocation
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:lnkASNumberToLocation' => 'Koppeling AS-nummer / Locatie',
    'Class:lnkASNumberToLocation+' => '',
    'Class:lnkASNumberToLocation/Name' => '%1$s / %2$s',
    'Class:lnkASNumberToLocation/Attribute:asnumber_id' => 'AS-nummer',
    'Class:lnkASNumberToLocation/Attribute:asnumber_id+' => '',
    'Class:lnkASNumberToLocation/Attribute:asnumber_name' => 'Naam AS-nummer',
    'Class:lnkASNumberToLocation/Attribute:asnumber_name+' => '',
    'Class:lnkASNumberToLocation/Attribute:asnumber_number' => 'AS-nummer',
    'Class:lnkASNumberToLocation/Attribute:asnumber_number+' => '',
    'Class:lnkASNumberToLocation/Attribute:location_id' => 'Locatie',
    'Class:lnkASNumberToLocation/Attribute:location_id+' => '',
    'Class:lnkASNumberToLocation/Attribute:location_name' => 'Naam locatie',
    'Class:lnkASNumberToLocation/Attribute:locqtion_name+' => '',
));

//
// Class: ASNumberRange
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
    'Class:ASNumberRange' => 'AS-nummerreeks',
    'Class:ASNumberRange+' => 'Reeks van Autonomous System-nummers',
    'Class:ASNumberRange:baseinfo' => 'Algemene informatie',
    'Class:ASNumberRange:admininfo' => 'Administratieve informatie',
    'Class:ASNumberRange/Attribute:first_number' => 'Eerste nummer',
    'Class:ASNumberRange/Attribute:first_number+' => '',
    'Class:ASNumberRange/Attribute:last_number' => 'Laatste nummer',
    'Class:ASNumberRange/Attribute:last_number+' => '',
    'Class:ASNumberRange/Attribute:org_id+' => 'De entiteit waaraan de reeks is toegewezen',
    'Class:ASNumberRange/Attribute:registrar_id' => 'Registrar',
    'Class:ASNumberRange/Attribute:registrar_id+' => 'De instantie die verantwoordelijk is voor de toekenningen in deze reeks',
    'Class:ASNumberRange/Attribute:registrar_name' => 'Naam registrar',
    'Class:ASNumberRange/Attribute:registrar_name+' => '',
    'Class:ASNumberRange/Attribute:asnumbers_list' => 'AS-nummers',
    'Class:ASNumberRange/Attribute:asnumbers_list+' => 'AS-nummers die deel uitmaken van de reeks',
));

//
// Class: VRF
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VRF' => 'VRF',
	'Class:VRF+' => 'Virtual Routing and Forwarding',
	'Class:VRF:baseinfo' => 'Algemene informatie',
	'Class:VRF/Attribute:route_dist' => 'Route Distinguisher',
	'Class:VRF/Attribute:route_dist+' => '',
	'Class:VRF/Attribute:route_trgt' => 'Route Target',
	'Class:VRF/Attribute:route_trgt+' => '',
	'Class:VRF/Attribute:subnets_list' => 'Subnets',
	'Class:VRF/Attribute:subnets_list+' => '',
	'Class:VRF/Attribute:physicalinterfaces_list' => 'Fysieke netwerkinterfaces',
	'Class:VRF/Attribute:physicalinterfaces_list+' => 'Lijst van alle fysieke netwerkinterfaces die aan de VRF gekoppeld zijn',
	'Class:VRF/Attribute:networkdevicevirtualinterfaces_list' => 'Virtuele interfaces van netwerkapparaten',
	'Class:VRF/Attribute:networkdevicevirtualinterfaces_list+' => 'Lijst van alle virtuele interfaces van netwerkapparaten die aan de VRF gekoppeld zijn',
	'Class:VRF/Tab:ipaddresses_list' => 'IP\'s van interfaces',
	'Class:VRF/Tab:ipaddresses_list+' => 'Lijst van alle IP-adressen die gehost worden op alle IP-interfaces die aan het CI gekoppeld zijn',
));

//
// Class: lnkPhysicalInterfaceToVRF
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkPhysicalInterfaceToVRF' => 'Koppeling Fysieke interface / VRF',
	'Class:lnkPhysicalInterfaceToVRF+' => '',
	'Class:lnkPhysicalInterfaceToVRF/Name' => '%1$s / %2$s',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_id' => 'Fysieke interface',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_id+' => '',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_name' => 'Naam fysieke interface',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_name+' => '',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_device_id' => 'Apparaat',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_device_id+' => '',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_device_name' => 'Naam apparaat',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:physicalinterface_device_name+' => '',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:vrf_id' => 'VRF',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:vrf_id+' => '',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:vrf_name' => 'Naam VRF',
	'Class:lnkPhysicalInterfaceToVRF/Attribute:vrf_name+' => '',
));

//
// NetworkDevice
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NetworkDevice/Attribute:physicalinterface_list' => 'Fysieke netwerkinterfaces',
	'Class:NetworkDevice/Attribute:physicalinterface_list+' => 'Lijst van alle fysieke netwerkinterfaces die aan het netwerkapparaat gekoppeld zijn',
	'Class:NetworkDevice/Attribute:networkdevicevirtualinterfaces_list' => 'Virtuele netwerkinterfaces',
	'Class:NetworkDevice/Attribute:networkdevicevirtualinterfaces_list+' => 'Lijst van alle virtuele netwerkinterfaces die aan het netwerkapparaat gekoppeld zijn',
	'Class:NetworkDevice/Tab:ipaddresses_list' => 'IP\'s van interfaces',
	'Class:NetworkDevice/Tab:ipaddresses_list+' => 'Lijst van alle IP-adressen die gehost worden op alle fysieke en virtuele interfaces die aan het netwerkapparaat gekoppeld zijn',
));

//
// NetworkDeviceVirtualInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:NetworkDeviceVirtualInterface' => 'Virtuele interface netwerkapparaat',
	'Class:NetworkDeviceVirtualInterface+' => 'Virtuele interface die aan een netwerkapparaat gekoppeld is',
	'Class:NetworkDeviceVirtualInterface/Name' => '%2$s %1$s',
	'Class:NetworkDeviceVirtualInterface/Attribute:status' => 'Status',
	'Class:NetworkDeviceVirtualInterface/Attribute:status+' => '',
	'Class:NetworkDeviceVirtualInterface/Attribute:status/Value:active' => 'Actief',
	'Class:NetworkDeviceVirtualInterface/Attribute:status/Value:active+' => '',
	'Class:NetworkDeviceVirtualInterface/Attribute:status/Value:inactive' => 'Inactief',
	'Class:NetworkDeviceVirtualInterface/Attribute:status/Value:inactive+' => '',
	'Class:NetworkDeviceVirtualInterface/Attribute:networkdevice_id' => 'Netwerkapparaat',
	'Class:NetworkDeviceVirtualInterface/Attribute:networkdevice_id+' => '',
    'Class:NetworkDeviceVirtualInterface/Attribute:org_id' => 'Organisatie',
    'Class:NetworkDeviceVirtualInterface/Attribute:org_id+' => 'Organisatie waartoe het netwerkapparaat behoort',
    'Class:NetworkDeviceVirtualInterface/Attribute:rack_id' => 'Rack',
    'Class:NetworkDeviceVirtualInterface/Attribute:rack_id+' => 'Rack waarin het netwerkapparaat is geplaatst',
	'Class:NetworkDeviceVirtualInterface/Attribute:vlans_list' => 'VLAN\'s',
	'Class:NetworkDeviceVirtualInterface/Attribute:vlans_list+' => '',
	'Class:NetworkDeviceVirtualInterface/Attribute:vrfs_list' => 'VRF\'s',
	'Class:NetworkDeviceVirtualInterface/Attribute:vrfs_list+' => '',
));

//
// Class: lnkNetworkDeviceVirtualInterfaceToVLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN' => 'Koppeling Virtuele interface netwerkapparaat / VLAN',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Name' => '%1$s / %2$s',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_id' => 'Virtuele interface netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_id+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_name' => 'Naam virtuele interface netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_name+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_device_id' => 'Netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_device_id+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_device_name' => 'Naam netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:networkdevicevirtualinterface_device_name+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:vlan_id' => 'VLAN',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:vlan_id+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:vlan_tag' => 'Tag',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:vlan_tag+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:mode' => 'Modus',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:mode+' => 'Modus tagged of untagged',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:mode/Value:tagged' => 'Tagged',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:mode/Value:tagged+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:mode/Value:untagged' => 'Untagged',
	'Class:lnkNetworkDeviceVirtualInterfaceToVLAN/Attribute:mode/Value:untagged+' => '',
));

//
// Class: lnkNetworkDeviceVirtualInterfaceToVRF
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF' => 'Koppeling Virtuele interface netwerkapparaat / VRF',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Name' => '%1$s / %2$s',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_id' => 'Virtuele interface netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_id+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_name' => 'Naam virtuele interface netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_name+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_device_id' => 'Netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_device_id+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_device_name' => 'Naam netwerkapparaat',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:networkdevicevirtualinterface_device_name+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:vrf_id' => 'VRF',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:vrf_id+' => '',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:vrf_name' => 'Naam VRF',
	'Class:lnkNetworkDeviceVirtualInterfaceToVRF/Attribute:vrf_name+' => '',
));

//
// VLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VLAN/Attribute:physicalinterface_list+' => 'Lijst van alle fysieke netwerkinterfaces die aan het VLAN gekoppeld zijn',
	'Class:VLAN/Attribute:networkdevicevirtualinterfaces_list' => 'Virtuele interfaces van netwerkapparaten',
	'Class:VLAN/Attribute:networkdevicevirtualinterfaces_list+' => 'Lijst van alle virtuele interfaces van netwerkapparaten die aan het VLAN gekoppeld zijn',
	'Class:VLAN/Attribute:interfaces_list' => 'Netwerkinterfaces',
	'Class:VLAN/Attribute:interfaces_list+' => 'Lijst van alle netwerkinterfaces die aan dit VLAN gekoppeld zijn',
));

//
// Application Menu
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Menu:ConfigManagement:TeemIpNetworking' => 'Netwerken',
	'Menu:ConfigManagement:TeemIpNetworking:Interfaces' => 'Interfaces',
	'Menu:ConfigManagement:TeemIpNetworking:Connectivity' => 'Connectiviteit',
	'Menu:ConfigManagement:TeemIpNetworking:Naming' => 'Naamgeving',
    'Menu:NetworkMgmt:Typology' => 'Configuratie netwerktypologie',

//
// Management of AS Numbers
//
    // Creation Management
    'UI:IPManagement:Action:New:ASNumberRange:WrongNumberOrder' => 'Het eerste nummer is groter dan of gelijk aan het laatste nummer',
    'UI:IPManagement:Action:New:ASNumber:NotInRange' => 'Het AS-nummer ligt niet in de opgegeven AS-nummerreeks',

//
// Management of Domains
//
	// Creation Management
	'UI:IPManagement:Action:New:Domain:NameCollision' => 'Domeinnaam bestaat al!',

	// Update Management
	'UI:IPManagement:Action:ChangeOrg:Domain:HasParentInOtherOrg' => 'Organisatie kan niet gewijzigd worden: het bovenliggende domein behoort niet tot de nieuwe organisatie!',
	'UI:IPManagement:Action:ChangeOrg:Domain:HasChildren' => 'Organisatie kan niet gewijzigd worden: het domein heeft onderliggende domeinen!',
	'UI:IPManagement:Action:ChangeOrg:Domain:HasHosts' => 'Organisatie kan niet gewijzigd worden: hosts van de oorspronkelijke organisatie gebruiken het domein!',
	'UI:IPManagement:Action:ChangeOrg:Domain:HasZones' => 'Organisatie kan niet gewijzigd worden: er zijn zones gebaseerd op het domein!',

	// Display list of domains
	'UI:IPManagement:Action:DisplayList:Domain' => 'Lijst weergeven',
	'UI:IPManagement:Action:DisplayList:Domain+' => '',
	'UI:IPManagement:Action:DisplayList:Domain:PageTitle_Class' => 'DNS-domeinen',
	'UI:IPManagement:Action:DisplayList:Domain:Title_Class' => 'DNS-domeinen',

	// Display tree of domains
	'UI:IPManagement:Action:DisplayTree:Domain' => 'Boomstructuur weergeven',
	'UI:IPManagement:Action:DisplayTree:Domain+' => '',
	'UI:IPManagement:Action:DisplayTree:Domain:PageTitle_Class' => 'DNS-domeinen',
	'UI:IPManagement:Action:DisplayTree:Domain:Title_Class' => 'DNS-domeinen',
	'UI:IPManagement:Action:DisplayTree:Domain:OrgName' => 'Organisatie %1$s',

	// Delegate action on domains
	'UI:IPManagement:Action:Delegate:Domain' => 'Delegeren',
	'UI:IPManagement:Action:Delegate:Domain:PageTitle_Object_Class' => '%1$s - Delegeren',
	'UI:IPManagement:Action:Delegate:Domain:Title_Class_Object' => '%1$s %2$s delegeren aan organisatie',
	'UI:IPManagement:Action:Delegate:Domain:ChildDomain' => 'Organisatie waaraan het domein gedelegeerd wordt:',
	'UI:IPManagement:Action:Delegate:Domain:NoChildOrg' => 'De organisatie van het domein heeft geen onderliggende organisaties, daarom kan het domein niet gedelegeerd worden!',
	'UI:IPManagement:Action:Delegate:Domain:NoOtherOrg' => 'Er is geen andere organisatie dan die van het domein!',
	'UI:IPManagement:Action:Delegate:Domain:IsDelegated' => 'Het domein is al gedelegeerd!',
	'UI:IPManagement:Action:Delegate:Domain:CannotBeDelegated' => 'Domein kan niet gedelegeerd worden: %1$s',
	'UI:IPManagement:Action:Delegate:Domain:NoChangeOfOrganization' => 'De organisatie waaraan het domein gedelegeerd wordt, mag niet dezelfde zijn als die van het domein!',
	'UI:IPManagement:Action:Delegate:Domain:HasHosts' => 'Het domein heeft hosts!',
	'UI:IPManagement:Action:Delegate:Domain:HasSubDomains' => 'Het domein heeft subdomeinen!',
	'UI:IPManagement:Action:Delegate:Domain:HasZones' => 'Er verwijzen zones naar het domein!',
	'UI:IPManagement:Action:Delegate:Domain:Done' => '%1$s %2$s is gedelegeerd.',

	// Undelegate action on domains
	'UI:IPManagement:Action:Undelegate:Domain' => 'Delegatie intrekken',
	'UI:IPManagement:Action:Undelegate:Domain:PageTitle_Object_Class' => '%1$s - Delegatie intrekken',
	'UI:IPManagement:Action:Undelegate:Domain:CannotBeUndelegated' => 'Delegatie van het domein kan niet ingetrokken worden: %1$s',
	'UI:IPManagement:Action:Undelegate:Domain:IsNotDelegated' => 'Het domein is niet gedelegeerd',
	'UI:IPManagement:Action:Undelegate:Domain:HasHosts' => 'Het domein heeft hosts!',
	'UI:IPManagement:Action:Undelegate:Domain:HasSubDomains' => 'Het domein heeft subdomeinen!',
	'UI:IPManagement:Action:Undelegate:Domain:HasZones' => 'Er verwijzen zones naar het domein!',
	'UI:IPManagement:Action:Undelegate:Domain:Done' => 'Delegatie van %1$s %2$s is ingetrokken.',

	// Look for domain when exploding FQDN
	'UI:IPManagement:Action:ExplodeFQDN:Domain:Error:CannotFindDomain' => 'Kan geen geregistreerd domein vinden in de FQDN!',
));
