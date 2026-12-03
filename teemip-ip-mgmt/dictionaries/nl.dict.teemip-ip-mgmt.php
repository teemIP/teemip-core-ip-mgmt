<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//////////////////////////////////////////////////////////////////////
// Classes in 'Teemip-ip-Mgmt Module'
//////////////////////////////////////////////////////////////////////
//

//
// Class: IPObject
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPObject' => 'IP-object',
	'Class:IPObject+' => '',
	'IPObject:GlobalParams' => 'Globale instellingen',
	'IPObject:GlobalParams+' => 'Standaard globale instellingen op organisatieniveau en de instellingen die daadwerkelijk voor het object worden gebruikt',
	'Class:IPObject:GeneralConfigParameters' => 'Organisatie-instellingen',
	'Class:IPObject/Attribute:finalclass' => 'Subklasse',
	'Class:IPObject/Attribute:finalclass+' => 'Naam van de uiteindelijke klasse',
	'Class:IPObject/Attribute:org_id' => 'Organisatie',
	'Class:IPObject/Attribute:org_id+' => '',
	'Class:IPObject/Attribute:org_name' => 'Naam organisatie',
	'Class:IPObject/Attribute:org_name+' => '',
	'Class:IPObject/Attribute:status' => 'Status',
	'Class:IPObject/Attribute:status+' => '',
	'Class:IPObject/Attribute:status/Value:reserved' => 'Gereserveerd',
	'Class:IPObject/Attribute:status/Value:reserved+' => '',
	'Class:IPObject/Attribute:status/Value:allocated' => 'Toegekend',
	'Class:IPObject/Attribute:status/Value:allocated+' => '',
	'Class:IPObject/Attribute:status/Value:released' => 'Vrijgegeven',
	'Class:IPObject/Attribute:status/Value:released+' => '',
	'Class:IPObject/Attribute:status/Value:unassigned' => 'Niet toegewezen',
	'Class:IPObject/Attribute:status/Value:unassigned+' => '',
	'Class:IPObject/Attribute:comment' => 'Opmerking',
	'Class:IPObject/Attribute:comment+' => '',
	'Class:IPObject/Attribute:requestor_id' => 'Aanvrager',
	'Class:IPObject/Attribute:requestor_id+' => '',
	'Class:IPObject/Attribute:requestor_name' => 'Naam aanvrager',
	'Class:IPObject/Attribute:requestor_name+' => '',
	'Class:IPObject/Attribute:allocation_date' => 'Toekenningsdatum',
	'Class:IPObject/Attribute:allocation_date+' => 'Datum waarop het IP-object is toegekend',
	'Class:IPObject/Attribute:release_date' => 'Vrijgavedatum',
	'Class:IPObject/Attribute:release_date+' => 'Datum waarop het IP-object is vrijgegeven en niet meer wordt gebruikt.',
	'Class:IPObject/Attribute:ipconfig_id' => 'Globale IP-instellingen',
	'Class:IPObject/Attribute:ipconfig_id+' => '',
	'Class:IPObject/Attribute:contact_list' => 'Contacten',
	'Class:IPObject/Attribute:contact_list+' => 'Contacten gekoppeld aan het IP-object',
	'Class:IPObject/Attribute:document_list' => 'Documenten',
	'Class:IPObject/Attribute:document_list+' => 'Documenten gekoppeld aan het IP-object',
));

//
// Class: lnkContactToIPObject
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkContactToIPObject' => 'Koppeling Contact / IP-object',
	'Class:lnkContactToIPObject+' => '',
	'Class:lnkContactToIPObject/Name' => '%1$s / %2$s',
	'Class:lnkContactToIPObject/Attribute:ipobject_id' => 'IP-object',
	'Class:lnkContactToIPObject/Attribute:ipobject_id+' => '',
	'Class:lnkContactToIPObject/Attribute:contact_id' => 'Contact',
	'Class:lnkContactToIPObject/Attribute:contact_id+' => '',
	'Class:lnkContactToIPObject/Attribute:contact_name' => 'Naam contact',
	'Class:lnkContactToIPObject/Attribute:contact_name+' => '',
));

//
// Class: lnkDocToIPObject
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkDocToIPObject' => 'Koppeling Document / IP-object',
	'Class:lnkDocToIPObject+' => '',
	'Class:lnkDocToIPObject/Name' => '%1$s / %2$s',
	'Class:lnkDocToIPObject/Attribute:ipobject_id' => 'IP-object',
	'Class:lnkDocToIPObject/Attribute:ipobject_id+' => '',
	'Class:lnkDocToIPObject/Attribute:document_id' => 'Document',
	'Class:lnkDocToIPObject/Attribute:document_id+' => '',
	'Class:lnkDocToIPObject/Attribute:document_name' => 'Naam document',
	'Class:lnkDocToIPObject/Attribute:document_name+' => '',
));

//
// Class: lnkIPObjectToTicket
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPObjectToTicket' => 'Koppeling IP-object / Ticket',
	'Class:lnkIPObjectToTicket+' => '',
	'Class:lnkIPObjectToTicket/Name' => '%1$s / %2$s',
	'Class:lnkIPObjectToTicket/Attribute:ipobject_id_finalclass_recall' => 'Type IP-object',
	'Class:lnkIPObjectToTicket/Attribute:ipobject_id_finalclass_recall+' => '',
	'Class:lnkIPObjectToTicket/Attribute:ipobject_id' => 'IP-object',
	'Class:lnkIPObjectToTicket/Attribute:ipobject_id+' => '',
	'Class:lnkIPObjectToTicket/Attribute:ticket_id' => 'Ticket',
	'Class:lnkIPObjectToTicket/Attribute:ticket_id+' => '',
	'Class:lnkIPObjectToTicket/Attribute:ticket_ref' => 'Nummer',
	'Class:lnkIPObjectToTicket/Attribute:ticket_ref+' => '',
	'Class:lnkIPObjectToTicket/Attribute:ticket_title' => 'Titel',
	'Class:lnkIPObjectToTicket/Attribute:ticket_title+' => '',
));

//
// Class: IPBlock
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPBlock' => 'Subnetblok',
	'Class:IPBlock+' => '',
	'Class:IPBlock:baseinfo' => 'Algemene informatie',
	'Class:IPBlock:automation' => 'Automatisering',
	'Class:IPBlock:delegationinfo' => 'Delegatie-informatie',
	'Class:IPBlock:ipinfo' => 'IP-informatie',
	'Class:IPBlock:DelegatedToChild' => '<delegation_highlight>Gedelegeerd aan organisatie: </delegation_highlight>%1$s',
	'Class:IPBlock:DelegatedFromParent' => '<delegation_highlight>Gedelegeerd door organisatie: </delegation_highlight>%1$s',
	'Class:IPBlock:localconfigparameters' => 'Instellingen subnetblok',
	'Class:IPBlock/Attribute:name' => 'Naam',
	'Class:IPBlock/Attribute:name+' => '',
	'Class:IPBlock/Attribute:ipblocktype_id' => 'Type',
	'Class:IPBlock/Attribute:ipblocktype_id+' => 'Type subnetblok',
	'Class:IPBlock/Attribute:ipblocktype_name' => 'Naam type',
	'Class:IPBlock/Attribute:ipblocktype_name+' => '',
	'Class:IPBlock/Attribute:allocation_date' => 'Toekenningsdatum',
	'Class:IPBlock/Attribute:allocation_date+' => 'Datum waarop het subnetblok is toegekend',
	'Class:IPBlock/Attribute:parent_org_id' => 'Gedelegeerd door',
	'Class:IPBlock/Attribute:parent_org_id+' => 'Organisatie die het subnetblok heeft gedelegeerd',
	'Class:IPBlock/Attribute:parent_org_name' => 'Naam delegerende organisatie',
	'Class:IPBlock/Attribute:parent_org_name+' => 'Naam van de organisatie die het subnetblok heeft gedelegeerd',
	'Class:IPBlock/Attribute:occupancy' => 'Gebruikte ruimte',
	'Class:IPBlock/Attribute:occupancy+' => '',
	'Class:IPBlock/Attribute:children_occupancy' => 'Ruimte gebruikt door onderliggende blokken',
	'Class:IPBlock/Attribute:children_occupancy+' => '',
	'Class:IPBlock/Attribute:subnet_occupancy' => 'Ruimte gebruikt door subnets',
	'Class:IPBlock/Attribute:subnet_occupancy+' => '',
	'Class:IPBlock/Attribute:location_list' => 'Locaties',
	'Class:IPBlock/Attribute:location_list+' => 'Locaties waarover het subnetblok zich uitstrekt',
	'Class:IPBlock/Attribute:origin' => 'Herkomst',
	'Class:IPBlock/Attribute:origin+' => 'Waar het blok vandaan komt: regionaal of lokaal internetregister of een andere organisatie',
	'Class:IPBlock/Attribute:origin/Value:rir' => 'RIR',
	'Class:IPBlock/Attribute:origin/Value:rir+' => 'Regionaal internetregister',
	'Class:IPBlock/Attribute:origin/Value:lir' => 'LIR',
	'Class:IPBlock/Attribute:origin/Value:lir+' => 'Lokaal internetregister',
	'Class:IPBlock/Attribute:origin/Value:other' => 'Overig',
	'Class:IPBlock/Attribute:origin/Value:other+' => 'IT-afdeling...',
	'Class:IPBlock/Attribute:registrar_id' => 'Registrar',
	'Class:IPBlock/Attribute:registrar_id+' => 'Bijbehorend regionaal of lokaal internetregister',
	'Class:IPBlock/Attribute:registrar_name' => 'Naam registrar',
	'Class:IPBlock/Attribute:registrar_name+' => '',
));

//
// Class extensions for IPBlock
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPBlock/Tab:globalparam' => 'Globale instellingen',
	'Class:IPBlock/Tab:childblock' => 'Onderliggende blokken',
	'Class:IPBlock/Tab:childblock+' => 'Blokken die aan dit blok gekoppeld zijn',
	'Class:IPBlock/Tab:childblock/SelectList' => 'Weergave wijzigen',
	'Class:IPBlock/Tab:childblock/SelectList0' => 'Alleen onderliggende blokken weergeven',
	'Class:IPBlock/Tab:childblock/SelectList1' => 'Volledige hiërarchie van onderliggende blokken weergeven',
	'Class:IPBlock/Tab:childblock/List0' => 'Alleen onderliggende blokken',
	'Class:IPBlock/Tab:childblock/List1' => 'Volledige hiërarchie van onderliggende blokken',
	'Class:IPBlock/Tab:childblock-count' => 'Onderliggende blokken: %1$s',
	'Class:IPBlock/Tab:childblock-count-percent' => ' Ruimte gebruikt door onderliggende blokken.',
	'Class:IPBlock/Tab:childblock-count-percent-remain' => 'Ruimte gebruikt door onderliggende blokken in de resterende ruimte: %1$.1f %%',
	'Class:IPBlock/Tab:subnet' => 'Subnets',
	'Class:IPBlock/Tab:subnet+' => 'Subnets die aan dit blok gekoppeld zijn',
	'Class:IPBlock/Tab:subnet-count' => 'Subnets: %1$s',
	'Class:IPBlock/Tab:subnet-count-percent' => ' Ruimte gebruikt door subnets',
	'Class:IPBlock/Tab:subnet-count-percent-remain' => 'Ruimte gebruikt door subnets in de resterende ruimte: %1$.1f %%',
));

//
// Class: lnkBlockToLocation
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPBlockToLocation' => 'Koppeling Blok / Locatie',
	'Class:lnkIPBlockToLocation+' => '',
	'Class:lnkIPBlockToLocation/Name' => '%1$s / %2$s',
	'Class:lnkIPBlockToLocation/Attribute:block_id' => 'Blok',
	'Class:lnkIPBlockToLocation/Attribute:block_id+' => '',
	'Class:lnkIPBlockToLocation/Attribute:block_name' => 'Naam blok',
	'Class:lnkIPBlockToLocation/Attribute:block_name+' => '',
	'Class:lnkIPBlockToLocation/Attribute:location_id' => 'Locatie',
	'Class:lnkIPBlockToLocation/Attribute:location_id+' => '',
	'Class:lnkIPBlockToLocation/Attribute:location_name' => 'Naam locatie',
	'Class:lnkIPBlockToLocation/Attribute:location_name+' => '',
));

//
// Class: IPv4Block
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv4Block' => 'IPv4-subnetblok',
	'Class:IPv4Block+' => '',
	'Class:IPv4Block/ComplementaryName' => '%1$s - %2$s',
	'Class:IPv4Block/Attribute:parent_id' => 'Bovenliggend blok',
	'Class:IPv4Block/Attribute:parent_id+' => '',
	'Class:IPv4Block/Attribute:parent_name' => 'Naam bovenliggend blok',
	'Class:IPv4Block/Attribute:parent_name+' => '',
	'Class:IPv4Block/Attribute:parent_origin' => 'Herkomst bovenliggend blok',
	'Class:IPv4Block/Attribute:parent_origin+' => '',
	'Class:IPv4Block/Attribute:firstip' => 'Eerste IP',
	'Class:IPv4Block/Attribute:firstip+' => 'Eerste IP-adres van het subnetblok',
	'Class:IPv4Block/Attribute:lastip' => 'Laatste IP',
	'Class:IPv4Block/Attribute:lastip+' => 'Laatste IP-adres van het subnetblok',
	'Class:IPv4Block/Attribute:ipconfig_ipv4_block_min_size' => 'Minimale grootte van IPv4-subnetblokken',
	'Class:IPv4Block/Attribute:ipconfig_ipv4_block_min_size+' => '',
	'Class:IPv4Block/Attribute:ipconfig_ipv4_block_cidr_aligned' => 'IPv4-subnetblokken uitlijnen op CIDR',
	'Class:IPv4Block/Attribute:ipconfig_ipv4_block_cidr_aligned+' => '',
	'Class:IPv4Block/Attribute:ipv4_block_min_size' => 'Minimale grootte',
	'Class:IPv4Block/Attribute:ipv4_block_min_size+' => '',
	'Class:IPv4Block/Attribute:ipv4_block_cidr_aligned' => 'Blok uitlijnen op CIDR',
	'Class:IPv4Block/Attribute:ipv4_block_cidr_aligned+' => '',
	'Class:IPv4Block/Attribute:ipv4_block_cidr_aligned/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPv4Block/Attribute:ipv4_block_cidr_aligned/Value:bca_no' => 'Geforceerd op Nee',
	'Class:IPv4Block/Attribute:ipv4_block_cidr_aligned/Value:bca_yes' => 'Geforceerd op Ja',
));

//
// Class: IPSubnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPSubnet' => 'Subnet',
	'Class:IPSubnet+' => '',
	'Class:IPSubnet:baseinfo' => 'Algemene informatie',
	'Class:IPSubnet:ipinfo' => 'IP-informatie',
	'Class:IPSubnet:automation' => 'Automatisering',
	'Class:IPSubnet:localconfigparameters' => 'Instellingen subnet',
	'Class:IPSubnet/ComplementaryName' => '%1$s - %2$s',
	'Class:IPSubnet/Attribute:name' => 'Naam',
	'Class:IPSubnet/Attribute:name+' => '',
	'Class:IPSubnet/Attribute:type' => 'Type',
	'Class:IPSubnet/Attribute:type+' => '',
	'Class:IPSubnet/Attribute:allocation_date' => 'Toekenningsdatum',
	'Class:IPSubnet/Attribute:allocation_date+' => 'Datum waarop het subnet is toegekend',
	'Class:IPSubnet/Attribute:release_date' => 'Vrijgavedatum',
	'Class:IPSubnet/Attribute:release_date+' => 'Datum waarop het subnet is vrijgegeven en niet meer wordt gebruikt.',
	'Class:IPSubnet/Attribute:ip_occupancy' => 'Geregistreerde IP\'s',
	'Class:IPSubnet/Attribute:ip_occupancy+' => '',
	'Class:IPSubnet/Attribute:range_occupancy' => 'Geregistreerde bereiken',
	'Class:IPSubnet/Attribute:range_occupancy+' => '',
	'Class:IPSubnet/Attribute:alarm_water_mark' => 'Status drempelwaarde-alarm',
	'Class:IPSubnet/Attribute:alarm_water_mark+' => '',
	'Class:IPSubnet/Attribute:alarm_water_mark/Value:no_alarm' => 'Er is nog geen alarm verstuurd',
	'Class:IPSubnet/Attribute:alarm_water_mark/Value:low_sent' => 'Alarm voor lage drempelwaarde is verstuurd',
	'Class:IPSubnet/Attribute:alarm_water_mark/Value:high_sent' => 'Alarm voor hoge drempelwaarde is verstuurd',
	'Class:IPSubnet/Attribute:ipconfig_reserve_subnet_ips' => 'Subnet-, gateway- en broadcast-IP\'s reserveren bij het aanmaken van een subnet',
	'Class:IPSubnet/Attribute:ipconfig_reserve_subnet_ips+' => '',
	'Class:IPSubnet/Attribute:ipconfig_reserve_subnet_ips/Value:reserve_no' => 'Nee',
	'Class:IPSubnet/Attribute:ipconfig_reserve_subnet_ips/Value:reserve_yes' => 'Ja',
	'Class:IPSubnet/Attribute:reserve_subnet_ips' => 'Subnet-, gateway- en broadcast-IP\'s reserveren',
	'Class:IPSubnet/Attribute:reserve_subnet_ips+' => 'Bepaal het beleid voor het reserveren van de subnet-, gateway- en broadcast-IP\'s',
	'Class:IPSubnet/Attribute:reserve_subnet_ips/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPSubnet/Attribute:reserve_subnet_ips/Value:reserve_no' => 'Geforceerd op nee',
	'Class:IPSubnet/Attribute:reserve_subnet_ips/Value:reserve_yes' => 'Geforceerd op ja',
	'Class:IPSubnet/Attribute:subnets_list' => 'NAT-subnets',
	'Class:IPSubnet/Attribute:subnets_list+' => 'Lijst van NAT-subnets',
	'Class:IPSubnet/Attribute:vlans_list' => 'VLAN\'s',
	'Class:IPSubnet/Attribute:vlans_list+' => 'Lijst van VLAN\'s waartoe het subnet behoort',
	'Class:IPSubnet/Attribute:vrfs_list' => 'VRF\'s',
	'Class:IPSubnet/Attribute:vrfs_list+' => 'Lijst van VRF\'s waartoe het subnet behoort',
	'Class:IPSubnet/Attribute:location_list' => 'Locaties',
	'Class:IPSubnet/Attribute:location_list+' => 'Locaties waarover het subnet zich uitstrekt',
	'Class:IPSubnet/Attribute:summary/cell0' => 'Geregistreerde IP\'s per status',
	'Class:IPSubnet/Attribute:summary/cell0+' => 'Totaal: %1$s',
));

//
// Class extensions for IPSubnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPSubnet/Tab:globalparam' => 'Globale instellingen',
	'Class:IPSubnet/Tab:ipregistered' => 'Geregistreerde IP\'s',
	'Class:IPSubnet/Tab:ipregistered+' => 'IP\'s die in het subnet geregistreerd zijn',
	'Class:IPSubnet/Tab:ipregistered-count' => ' - %1$s gereserveerd, %2$s toegekend, %3$s vrijgegeven, %4$s niet toegewezen van de %5$s',
	'Class:IPSubnet/Tab:ipfree-explain' => 'Lijst van de eerste %1$s vrije IP-adressen:',
	'Class:IPSubnet/Tab:ipfree-explainbis' => 'Lijst van ALLE vrije IP-adressen:',
	'Class:IPSubnet/Tab:iprange' => 'IP-bereiken',
	'Class:IPSubnet/Tab:iprange+' => 'IP-bereiken die deel uitmaken van het subnet',
	'Class:IPSubnet/Tab:iprange-count-percent' => ' ruimte gebruikt door IP-bereiken.',
	'Class:IPSubnet/Tab:notifications' => 'Meldingen',
	'Class:IPSubnet/Tab:notifications+' => 'Meldingen met betrekking tot dit subnet',
	'Class:IPSubnet/Tab:requests' => 'IP-verzoeken',
	'Class:IPSubnet/Tab:requests+' => 'IP-verzoeken met betrekking tot dit subnet',
	'Class:IPSubnet/Tab:changes' => 'IP-changes',
	'Class:IPSubnet/Tab:changes+' => 'IP-changes met betrekking tot dit subnet',
));

//
// Class: lnkIPSubnetToIPSubnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPSubnetToIPSubnet' => 'Koppeling Subnet / NAT-subnet',
	'Class:lnkIPSubnetToIPSubnet+' => '',
	'Class:lnkIPSubnetToIPSubnet/Name' => '%1$s / %2$s',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet2_id_finalclass_recall' => 'Type subnet',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet2_id_finalclass_recall+' => '',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet1_id' => 'Subnet',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet1_id+' => 'Te vertalen subnet',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet2_id' => 'NAT-subnet',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet2_id+' => 'Vertaald subnet',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet1_name' => 'Naam',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet1_name+' => 'Naam van het subnet',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet2_name' => 'Naam',
	'Class:lnkIPSubnetToIPSubnet/Attribute:ipsubnet2_name+' => 'Naam van het subnet',
));

//
// Class: lnkIPSubnetToVLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPSubnetToVLAN' => 'Koppeling Subnet / VLAN',
	'Class:lnkIPSubnetToVLAN+' => '',
	'Class:lnkIPSubnetToVLAN/Name' => '%1$s / %2$s',
	'Class:lnkIPSubnetToVLAN/Attribute:ipsubnet_id_finalclass_recall' => 'Type subnet',
	'Class:lnkIPSubnetToVLAN/Attribute:ipsubnet_id_finalclass_recall+' => '',
	'Class:lnkIPSubnetToVLAN/Attribute:ipsubnet_id' => 'Subnet',
	'Class:lnkIPSubnetToVLAN/Attribute:ipsubnet_id+' => '',
	'Class:lnkIPSubnetToVLAN/Attribute:ipsubnet_name' => 'Naam subnet',
	'Class:lnkIPSubnetToVLAN/Attribute:ipsubnet_name+' => '',
	'Class:lnkIPSubnetToVLAN/Attribute:vlan_id' => 'VLAN',
	'Class:lnkIPSubnetToVLAN/Attribute:vlan_id+' => '',
	'Class:lnkIPSubnetToVLAN/Attribute:vlan_tag' => 'VLAN-tag',
	'Class:lnkIPSubnetToVLAN/Attribute:vlan_tag+' => '',
));

//
// Class: lnkIPSubnetToVRF
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPSubnetToVRF' => 'Koppeling Subnet / VRF',
	'Class:lnkIPSubnetToVRF+' => '',
	'Class:lnkIPSubnetToVRF/Name' => '%1$s / %2$s',
	'Class:lnkIPSubnetToVRF/Attribute:ipsubnet_id_finalclass_recall' => 'Type subnet',
	'Class:lnkIPSubnetToVRF/Attribute:ipsubnet_id_finalclass_recall+' => '',
	'Class:lnkIPSubnetToVRF/Attribute:ipsubnet_id' => 'Subnet',
	'Class:lnkIPSubnetToVRF/Attribute:ipsubnet_id+' => '',
	'Class:lnkIPSubnetToVRF/Attribute:ipsubnet_name' => 'Naam subnet',
	'Class:lnkIPSubnetToVRF/Attribute:ipsubnet_name+' => '',
	'Class:lnkIPSubnetToVRF/Attribute:vrf_id' => 'VRF',
	'Class:lnkIPSubnetToVRF/Attribute:vrf_id+' => '',
));

//
// Class: lnkIPSubnetToLocation
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPSubnetToLocation' => 'Koppeling Subnet / Locatie',
	'Class:lnkIPSubnetToLocation+' => '',
	'Class:lnkIPSubnetToLocation/Name' => '%1$s / %2$s',
	'Class:lnkIPSubnetToLocation/Attribute:ipsubnet_id' => 'Subnet',
	'Class:lnkIPSubnetToLocation/Attribute:ipsubnet_id+' => '',
	'Class:lnkIPSubnetToLocation/Attribute:ipsubnet_name' => 'Naam subnet',
	'Class:lnkIPSubnetToLocation/Attribute:ipsubnet_name+' => '',
	'Class:lnkIPSubnetToLocation/Attribute:location_id' => 'Locatie',
	'Class:lnkIPSubnetToLocation/Attribute:location_id+' => '',
	'Class:lnkIPSubnetToLocation/Attribute:location_name' => 'Naam locatie',
	'Class:lnkIPSubnetToLocation/Attribute:location_name+' => '',
));

//
// Class: IPv4Subnet
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv4Subnet' => 'IPv4-subnet',
	'Class:IPv4Subnet+' => '',
	'Class:IPv4Subnet/ComplementaryName' => '%1$s - %2$s - %3$s',
	'Class:IPv4Subnet/Attribute:block_id' => 'Subnetblok',
	'Class:IPv4Subnet/Attribute:block_id+' => '',
	'Class:IPv4Subnet/Attribute:block_name' => 'Naam blok',
	'Class:IPv4Subnet/Attribute:block_name+' => '',
	'Class:IPv4Subnet/Attribute:ip' => 'Subnet-IP',
	'Class:IPv4Subnet/Attribute:ip+' => '',
	'Class:IPv4Subnet/Attribute:mask' => 'Masker',
	'Class:IPv4Subnet/Attribute:mask+' => '',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.0.0' => '255.255.0.0 - /16',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.128.0' => '255.255.128.0 - /17',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.192.0' => '255.255.192.0 - /18',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.224.0' => '255.255.224.0 - /19',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.240.0' => '255.255.240.0 - /20',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.248.0' => '255.255.248.0 - /21',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.252.0' => '255.255.252.0 - /22',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.254.0' => '255.255.254.0 - /23',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.0' => '255.255.255.0 - /24',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.128' => '255.255.255.128 - /25',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.192' => '255.255.255.192 - /26',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.224' => '255.255.255.224 - /27',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.240' => '255.255.255.240 - /28',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.248' => '255.255.255.248 - /29',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.252' => '255.255.255.252 - /30',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.254' => '255.255.255.254 - /31',
	'Class:IPv4Subnet/Attribute:mask/Value:255.255.255.255' => '255.255.255.255 - /32',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.0.0' => '/16',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.128.0' => '/17',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.192.0' => '/18',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.224.0' => '/19',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.240.0' => '/20',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.248.0' => '/21',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.252.0' => '/22',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.254.0' => '/23',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.0' => '/24',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.128' => '/25',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.192' => '/26',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.224' => '/27',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.240' => '/28',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.248' => '/29',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.252' => '/30',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.254' => '/31',
	'Class:IPv4Subnet/Attribute:mask/Value_cidr:255.255.255.255' => '/32',
	'Class:IPv4Subnet/Attribute:gatewayip' => 'Gateway-IP',
	'Class:IPv4Subnet/Attribute:gatewayip+' => '',
	'Class:IPv4Subnet/Attribute:broadcastip' => 'Broadcast-IP',
	'Class:IPv4Subnet/Attribute:broadcastip+' => '',
	'Class:IPv4Subnet/Attribute:summary' => 'Samenvatting',
	'Class:IPv4Subnet/Attribute:ipconfig_ipv4_gateway_ip_format' => 'Standaardformaat gateway-IP',
	'Class:IPv4Subnet/Attribute:ipconfig_ipv4_gateway_ip_format+' => '',
	'Class:IPv4Subnet/Attribute:ipv4_gateway_ip_format' => 'Formaat gateway-IP',
	'Class:IPv4Subnet/Attribute:ipv4_gateway_ip_format+' => '',
	'Class:IPv4Subnet/Attribute:ipv4_gateway_ip_format/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPv4Subnet/Attribute:ipv4_gateway_ip_format/Value:subnetip_plus_1' => 'Geforceerd op subnet-IP + 1',
	'Class:IPv4Subnet/Attribute:ipv4_gateway_ip_format/Value:broadcastip_minus_1' => 'Geforceerd op broadcast-IP - 1',
	'Class:IPv4Subnet/Attribute:ipv4_gateway_ip_format/Value:free_setup' => 'Geforceerd op vrije toekenning',
));

//
// Class: IPRange
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPRange' => 'IP-bereik',
	'Class:IPRange+' => '',
	'Class:IPRange:baseinfo' => 'Algemene informatie',
	'Class:IPRange:ipinfo' => 'IP-informatie',
	'Class:IPRange/Attribute:range' => 'Naam',
	'Class:IPRange/Attribute:range+' => '',
	'Class:IPRange/Attribute:usage_id' => 'Gebruik',
	'Class:IPRange/Attribute:usage_id+' => 'Waarvoor het bereik wordt gebruikt',
	'Class:IPRange/Attribute:usage_name' => 'Naam gebruik',
	'Class:IPRange/Attribute:usage_name+' => '',
	'Class:IPRange/Attribute:allocation_date' => 'Toekenningsdatum',
	'Class:IPRange/Attribute:allocation_date+' => 'Datum waarop het IP-bereik is toegekend',
	'Class:IPRange/Attribute:dhcp' => 'DHCP-bereik',
	'Class:IPRange/Attribute:dhcp+' => '',
	'Class:IPRange/Attribute:dhcp/Value:dhcp_no' => 'Nee',
	'Class:IPRange/Attribute:dhcp/Value:dhcp_no+' => '',
	'Class:IPRange/Attribute:dhcp/Value:dhcp_yes' => 'Ja',
	'Class:IPRange/Attribute:dhcp/Value:dhcp_yes+' => '',
	'Class:IPRange/Attribute:occupancy' => 'Geregistreerde IP\'s',
	'Class:IPRange/Attribute:occupancy+' => '',
	'Class:IPRange/Attribute:functionalcis_list' => 'DHCP-servers',
	'Class:IPRange/Attribute:functionalcis_list+' => 'Lijst van alle DHCP-servers die dit DHCP-bereik bedienen',
));

//
// Class extensions for IPRange
//                                                       

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPRange/Tab:ipregistered' => 'Geregistreerde IP\'s',
	'Class:IPRange/Tab:ipregistered+' => 'IP\'s die binnen het IP-bereik geregistreerd zijn',
	'Class:IPRange/Tab:ipregistered-count' => ' - %1$s gereserveerd, %2$s toegekend, %3$s vrijgegeven, %4$s niet toegewezen van de %5$s',
	'Class:IPRange/Tab:ipfree-explain' => 'Lijst van de eerste %1$s vrije IP-adressen:',
	'Class:IPRange/Tab:ipfree-explainbis' => 'Lijst van ALLE vrije IP-adressen:',
	'Class:IPRange/Tab:notifications' => 'Meldingen',
	'Class:IPRange/Tab:notifications+' => 'Meldingen met betrekking tot dit IP-bereik',
));

//
// Class: lnkFunctionalCIToIPRange
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkFunctionalCIToIPRange' => 'Koppeling Functioneel CI / IP-bereik',
	'Class:lnkFunctionalCIToIPRange+' => '',
	'Class:lnkFunctionalCIToIPRange/Name' => '%1$s / %2$s',
	'Class:lnkFunctionalCIToIPRange/Attribute:iprange_id_finalclass_recall' => 'Type IP-bereik',
	'Class:lnkFunctionalCIToIPRange/Attribute:iprange_id_finalclass_recall+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:iprange_id' => 'IP-bereik',
	'Class:lnkFunctionalCIToIPRange/Attribute:iprange_id+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:iprange_name' => 'Naam IP-bereik',
	'Class:lnkFunctionalCIToIPRange/Attribute:iprange_name+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:functionalci_id' => 'CI',
	'Class:lnkFunctionalCIToIPRange/Attribute:functionalci_id+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:functionalci_name' => 'Naam CI',
	'Class:lnkFunctionalCIToIPRange/Attribute:functionalci_name+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:role' => 'Rol',
	'Class:lnkFunctionalCIToIPRange/Attribute:role+' => 'Rol van de server voor het bereik',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:single' => 'Enkelvoudig',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:single+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:split_scope' => 'Split scope',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:split_scope+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:primary' => 'Primair',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:primary+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:secondary' => 'Secundair',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:secondary+' => '',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:active' => 'Actief',
	'Class:lnkFunctionalCIToIPRange/Attribute:role/Value:active+' => '',
));

//
// Class: IPv4Range
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv4Range' => 'IPv4-bereik',
	'Class:IPv4Range+' => '',
	'Class:IPv4Range/ComplementaryName' => '%1$s - %2$s',
	'Class:IPv4Range/Attribute:subnet_id' => 'Subnet',
	'Class:IPv4Range/Attribute:subnet_id+' => '',
	'Class:IPv4Range/Attribute:subnet_ip' => 'Subnet-IP',
	'Class:IPv4Range/Attribute:subnet_ip+' => '',
	'Class:IPv4Range/Attribute:firstip' => 'Eerste IP van het bereik',
	'Class:IPv4Range/Attribute:firstip+' => '',
	'Class:IPv4Range/Attribute:lastip' => 'Laatste IP van het bereik',
	'Class:IPv4Range/Attribute:lastip+' => '',
));

//
// Class: IPAddress
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPAddress' => 'IP-adres',
	'Class:IPAddress+' => '',
	'Class:IPAddress:baseinfo' => 'Algemene informatie',
	'Class:IPAddress:dnsinfo' => 'DNS-informatie',
	'Class:IPAddress:ipinfo' => 'IP-informatie',
	'Class:IPAddress:localconfigparameters' => 'IP-instellingen',
	'Class:IPAddress/ComplementaryName' => '%1$s - %2$s',
	'Class:IPAddress/Attribute:short_name' => 'Korte naam',
	'Class:IPAddress/Attribute:short_name+' => 'Meest linkse label van de FQDN',
	'Class:IPAddress/Attribute:domain_id' => 'DNS-domein',
	'Class:IPAddress/Attribute:domain_id+' => '',
	'Class:IPAddress/Attribute:domain_name' => 'Domeinnaam',
	'Class:IPAddress/Attribute:domain_name+' => 'Naam van het DNS-domein',
	'Class:IPAddress/Attribute:fqdn' => 'FQDN',
	'Class:IPAddress/Attribute:fqdn+' => 'Fully Qualified Domain Name',
	'Class:IPAddress/Attribute:aliases' => 'Aliassen',
	'Class:IPAddress/Attribute:aliases+' => 'Lijst van aliassen die voor de FQDN worden gebruikt',
	'Class:IPAddress/Attribute:usage_id' => 'Gebruik',
	'Class:IPAddress/Attribute:usage_id+' => '',
	'Class:IPAddress/Attribute:usage_name' => 'Naam gebruik',
	'Class:IPAddress/Attribute:usage_name+' => '',
	'Class:IPAddress/Attribute:ipinterface_id' => 'IP-interface',
	'Class:IPAddress/Attribute:ipinterface_id+' => '',
	'Class:IPAddress/Attribute:ipinterface_name' => 'Naam IP-interface',
	'Class:IPAddress/Attribute:ipinterface_name+' => '',
	'Class:IPAddress/Attribute:allocation_date' => 'Toekenningsdatum',
	'Class:IPAddress/Attribute:allocation_date+' => 'Datum waarop het IP-adres is toegekend',
	'Class:IPAddress/Attribute:release_date' => 'Vrijgavedatum',
	'Class:IPAddress/Attribute:release_date+' => 'Datum waarop het IP-adres is vrijgegeven en niet meer wordt gebruikt.',
	'Class:IPAddress/Attribute:ip_list' => 'NAT-IP\'s',
	'Class:IPAddress/Attribute:ip_list+' => 'Lijst van NAT-IP\'s',
	'Class:IPAddress/Attribute:finalclass' => 'Klasse',
	'Class:IPAddress/Attribute:finalclass+' => '',
	'Class:IPAddress/Attribute:ipconfig_ip_allow_duplicate_name' => 'Dubbele namen toestaan',
	'Class:IPAddress/Attribute:ipconfig_ip_allow_duplicate_name+' => '',
	'Class:IPAddress/Attribute:ipconfig_ip_allow_duplicate_name/Value:ipdup_no' => 'Nee',
	'Class:IPAddress/Attribute:ipconfig_ip_allow_duplicate_name/Value:ipdup_no+' => '',
	'Class:IPAddress/Attribute:ipconfig_ip_allow_duplicate_name/Value:ipdup_yes' => 'Ja',
	'Class:IPAddress/Attribute:ipconfig_ip_allow_duplicate_name/Value:ipdup_yes+' => '',
	'Class:IPAddress/Attribute:ipconfig_:ip_allow_duplicate_name/Value:ipdup_dualstack' => 'Dual stack',
	'Class:IPAddress/Attribute:ipconfig_ip_allow_duplicate_name/Value:ipdup_dualstack+' => 'Dubbele namen zijn toegestaan tussen één IPv4- en één IPv6-adres',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name' => 'Dubbele namen toestaan',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name+' => '',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name/Value:ipdup_no' => 'Nee',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name/Value:ipdup_no+' => '',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name/Value:ipdup_yes' => 'Ja',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name/Value:ipdup_yes+' => '',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name/Value:ipdup_dualstack' => 'Dual stack',
	'Class:IPAddress/Attribute:ip_allow_duplicate_name/Value:ipdup_dualstack+' => 'Dubbele namen zijn toegestaan tussen één IPv4- en één IPv6-adres',
	'Class:IPAddress/Attribute:ipconfig_ping_before_assign' => 'IP pingen voordat het wordt toegewezen',
	'Class:IPAddress/Attribute:ipconfig_ping_before_assign+' => '',
	'Class:IPAddress/Attribute:ipconfig_ping_before_assign/Value:ping_no' => 'Nee',
	'Class:IPAddress/Attribute:ipconfig_ping_before_assign/Value:ping_no+' => '',
	'Class:IPAddress/Attribute:ipconfig_ping_before_assign/Value:ping_yes' => 'Ja',
	'Class:IPAddress/Attribute:ipconfig_ping_before_assign/Value:ping_yes+' => '',
	'Class:IPAddress/Attribute:ping_before_assign' => 'IP pingen voordat het wordt toegewezen',
	'Class:IPAddress/Attribute:ping_before_assign+' => '',
	'Class:IPAddress/Attribute:ping_before_assign/Value:default' => 'Volgens globale IP-instellingen',
	'Class:IPAddress/Attribute:ping_before_assign/Value:ping_no' => 'Nee',
	'Class:IPAddress/Attribute:ping_before_assign/Value:ping_no+' => '',
	'Class:IPAddress/Attribute:ping_before_assign/Value:ping_yes' => 'Ja',
	'Class:IPAddress/Attribute:ping_before_assign/Value:ping_yes+' => '',
));

//
// Class extensions for IPAddress
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPAddress/Tab:globalparam' => 'Globale instellingen',
	'Class:IPAddress/Tab:parents' => 'Bovenliggende objecten',
	'Class:IPAddress/Tab:ip_list' => 'NAT-IP\'s',
	'Class:IPAddress/Tab:ip_list+' => 'Lijst van NAT-IP\'s',
	'Class:IPAddress/Tab:ci_list' => 'CI\'s',
	'Class:IPAddress/Tab:ci_list+' => 'Lijst van CI\'s die naar dit IP verwijzen:',
	'Class:IPAddress/Tab:ci_list_class' => '%1$s',
	'Class:IPAddress/Tab:NoCi' => 'Geen CI',
	'Class:IPAddress/Tab:NoCi+' => 'Geen enkel configuratie-item gebruikt dit IP',
	'Class:IPAddress/Tab:requests' => 'IP-verzoeken',
	'Class:IPAddress/Tab:requests+' => 'IP-verzoeken met betrekking tot dit IP',
	'Class:IPAddress/Tab:norequests' => 'Geen IP-verzoek',
	'Class:IPAddress/Tab:norequests+' => 'Geen IP-verzoeken met betrekking tot dit IP',
	'Class:IPAddress/Tab:changes' => 'IP-changes',
	'Class:IPAddress/Tab:changes+' => 'IP-changes met betrekking tot dit IP',
));

//
// Class: lnkIPAdressToIPAddress
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPAdressToIPAddress' => 'Koppeling IP / NAT-IP\'s',
	'Class:lnkIPAdressToIPAddress+' => '',
	'Class:lnkIPAdressToIPAddress/Name' => '%1$s / %2$s',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_id_finalclass_recall' => 'Type IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_id_finalclass_recall+' => '',
	'Class:lnkIPAdressToIPAddress/Attribute:ip1_id' => 'IP-adres',
	'Class:lnkIPAdressToIPAddress/Attribute:ip1_id+' => 'Te vertalen IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_id' => 'NAT-IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_id+' => 'Vertaald IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip1_short_name' => 'Korte naam IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip1_short_name+' => 'Meest linkse label van de FQDN',
	'Class:lnkIPAdressToIPAddress/Attribute:ip1_domain_name' => 'Domeinnaam IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip1_domain_name+' => 'Naam van het DNS-domein',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_short_name' => 'Korte naam NAT-IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_short_name+' => 'Meest linkse label van de FQDN',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_domain_name' => 'Domeinnaam NAT-IP',
	'Class:lnkIPAdressToIPAddress/Attribute:ip2_domain_name+' => 'Naam van het DNS-domein',
	'Class:lnkIPAdressToIPAddress/Attribute:external_service_port' => 'Externe servicepoort',
	'Class:lnkIPAdressToIPAddress/Attribute:external_service_port+' => 'Externe poort of bronpoort voor port forwarding',
	'Class:lnkIPAdressToIPAddress/Attribute:map_to_port' => 'Doorsturen naar poort',
	'Class:lnkIPAdressToIPAddress/Attribute:map_to_port+' => 'Interne poort of doelpoort voor port forwarding',
	'Class:lnkIPAdressToIPAddress/Attribute:protocol' => 'Protocol',
	'Class:lnkIPAdressToIPAddress/Attribute:protocol+' => 'Toegestane protocol(len). Laat leeg voor alle protocollen',
	'Class:lnkIPAdressToIPAddress/Attribute:protocol/Value:udp' => 'UDP',
	'Class:lnkIPAdressToIPAddress/Attribute:protocol/Value:tcp' => 'TCP',
	'Class:lnkIPAdressToIPAddress/Attribute:protocol/Value:both' => 'UDP / TCP',
	'Class:lnkIPAdressToIPAddress/Attribute:protocol/Value:sctp' => 'SCTP',
	'Class:lnkIPAdressToIPAddress/Attribute:protocol/Value:icmp' => 'ICMP',
));

//
// Class: lnkIPInterfaceToIPAddress
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkIPInterfaceToIPAddress' => 'Koppeling IP-interface / IP-adres',
	'Class:lnkIPInterfaceToIPAddress+' => '',
	'Class:lnkIPInterfaceToIPAddress/Name' => '%1$s / %2$s',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipaddress_id_finalclass_recall' => 'Type IP',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipaddress_id_finalclass_recall+' => '',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipinterface_id' => 'IP-interface',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipinterface_id+' => '',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipinterface_name' => 'Naam IP-interface',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipinterface_name+' => '',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipaddress_id' => 'IP-adres',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipaddress_id+' => '',
	'Class:lnkIPInterfaceToIPAddress/Attribute:usage_id' => 'Gebruik IP-adres',
	'Class:lnkIPInterfaceToIPAddress/Attribute:usage_id+' => '',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipaddress_org_name' => 'Naam organisatie IP-adres',
	'Class:lnkIPInterfaceToIPAddress/Attribute:ipaddress_org_name+' => '',
));

//
// Class: IPv4Address
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPv4Address' => 'IPv4-adres',
	'Class:IPv4Address+' => '',
	'Class:IPv4Address/Attribute:subnet_id' => 'Subnet',
	'Class:IPv4Address/Attribute:subnet_id+' => 'IPv4-subnet',
    'Class:IPv4Address/Attribute:subnet_ip' => 'Subnet-IP',
    'Class:IPv4Address/Attribute:subnet_ip+' => '',
	'Class:IPv4Address/Attribute:range_id' => 'Bereik',
	'Class:IPv4Address/Attribute:range_id+' => 'IPv4-bereik',
	'Class:IPv4Address/Attribute:ip' => 'Adres',
	'Class:IPv4Address/Attribute:ip+' => 'IPv4-adres',
));

//
// Class: IPRangeUsage
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPRangeUsage' => 'Gebruik IP-bereik',
	'Class:IPRangeUsage+' => 'Waarvoor een bereik van IP-adressen wordt gebruikt',
	'Class:IPRangeUsage/Attribute:org_id' => 'Organisatie',
	'Class:IPRangeUsage/Attribute:org_id+' => '',
	'Class:IPRangeUsage/Attribute:org_name' => 'Naam organisatie',
	'Class:IPRangeUsage/Attribute:org_name+' => '',
	'Class:IPRangeUsage/Attribute:name' => 'Naam',
	'Class:IPRangeUsage/Attribute:name+' => '',
	'Class:IPRangeUsage/Attribute:description' => 'Omschrijving',
	'Class:IPRangeUsage/Attribute:description+' => '',
	'Class:IPRangeUsage/Attribute:ipranges_list' => 'IP-bereiken',
	'Class:IPRangeUsage/Attribute:ipranges_list+' => 'IP-bereiken met dit gebruik',
));

//
// Class: IPBlockType
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPBlockType' => 'Type IP-blok',
	'Class:IPBlockType+' => 'Type blok',
	'Class:IPBlockType/Attribute:name' => 'Naam',
	'Class:IPBlockType/Attribute:name+' => '',
	'Class:IPBlockType/Attribute:description' => 'Omschrijving',
	'Class:IPBlockType/Attribute:description+' => '',
	'Class:IPBlockType/Attribute:blocks_list' => 'Blokken',
	'Class:IPBlockType/Attribute:blocks_list+' => 'Subnetblokken van dit type',
));

//
// Class: IPTriggerOnWaterMark
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPTriggerOnWaterMark' => 'Trigger (bij het bereiken van een IP-drempelwaarde)',
	'Class:IPTriggerOnWaterMark+' => '',
	'Class:IPTriggerOnWaterMark/Attribute:org_id' => 'Organisatie',
	'Class:IPTriggerOnWaterMark/Attribute:org_id+' => '',
	'Class:IPTriggerOnWaterMark/Attribute:org_name' => 'Naam organisatie',
	'Class:IPTriggerOnWaterMark/Attribute:org_name+' => '',
	'Class:IPTriggerOnWaterMark/Attribute:target_class' => 'Doelklasse',
	'Class:IPTriggerOnWaterMark/Attribute:target_class+' => '',
	'Class:IPTriggerOnWaterMark/Attribute:event' => 'Gebeurtenis',
	'Class:IPTriggerOnWaterMark/Attribute:event+' => 'Gebeurtenis die wordt gegenereerd wanneer de trigger wordt geactiveerd',
	'Class:IPTriggerOnWaterMark/Attribute:event/Value:cross_low' => 'Lage drempelwaarde is overschreden',
	'Class:IPTriggerOnWaterMark/Attribute:event/Value:cross_low+' => '',
	'Class:IPTriggerOnWaterMark/Attribute:event/Value:cross_high' => 'Hoge drempelwaarde is overschreden',
	'Class:IPTriggerOnWaterMark/Attribute:event/Value:cross_high+' => '',
));

//
// Class: IPObjTemplate
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:IPObjTemplate' => 'IP-sjabloon',
	'Class:IPObjTemplate+' => '',
	'Class:IPObjTemplate/Attribute:servicesubcategory_id' => 'Subcategorie service',
	'Class:IPObjTemplate/Attribute:servicesubcategory_id+' => '',
	'Class:IPObjTemplate/Attribute:request_type' => 'Soort verzoek',
	'Class:IPObjTemplate/Attribute:request_type+' => '',
	'Class:IPObjTemplate/Attribute:request_type/Value:ip_create' => 'Aanmaken IP',
	'Class:IPObjTemplate/Attribute:request_type/Value:ip_change' => 'Wijzigen IP',
	'Class:IPObjTemplate/Attribute:request_type/Value:ip_delete' => 'Verwijderen IP',
	'Class:IPObjTemplate/Attribute:request_type/Value:subnet_create' => 'Aanmaken subnet',
	'Class:IPObjTemplate/Attribute:request_type/Value:subnet_change' => 'Wijzigen subnet',
	'Class:IPObjTemplate/Attribute:request_type/Value:subnet_delete' => 'Verwijderen subnet',
));

//
// Application Menu
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Menu:IPManagement' => 'IP-beheer',
	'Menu:IPManagement+' => 'IP-beheer',
	'Menu:IPManagement:Overview:Total' => 'Totaal: %1s',
	'Menu:IPSpace' => 'IP-ruimte',
	'Menu:IPSpace+' => 'IP-ruimte',
	'Menu:IPSpace:IPv4Objects' => 'IPv4-objecten',
	'Menu:IPSpace:IPv4Objects+' => 'IPv4-objecten',
	'Menu:IPSpace:Options' => 'Parameters',
	'Menu:IPSpace:Options+' => 'Parameters',
	'Menu:NewIPObject' => 'Nieuw IP-object',
	'Menu:NewIPObject+' => 'Een nieuw IP-object aanmaken',
	'Menu:SearchIPObject' => 'IP-object zoeken',
	'Menu:SearchIPObject+' => 'Een IP-object zoeken',
	'Menu:IPv4ShortCut' => 'IPv4-snelkoppelingen',
	'Menu:IPv4ShortCut+' => 'Snelkoppeling die IPv4-objecten groepeert',
	'Menu:IPv4Block' => 'Subnetblokken',
	'Menu:IPv4Block+' => 'IPv4-subnetblokken',
	'Menu:IPv4Subnet' => 'Subnets',
	'Menu:IPv4Subnet+' => 'IPv4-subnets',
	'Menu:IPv4Subnet:Allocated' => 'Toegekende subnets',
	'Menu:IPv4Subnet:Allocated+' => 'Lijst van toegekende IPv4-subnets',
	'Menu:IPv4Range' => 'IP-bereiken',
	'Menu:IPv4Range+' => 'IPv4-bereiken',
	'Menu:IPv4Address' => 'IP-adressen',
	'Menu:IPv4Address+' => 'IPv4-adressen',
	'Menu:IPTools' => 'Hulpmiddelen',
	'Menu:IPTools+' => 'Verzameling IP-hulpmiddelen',
	'Menu:FindSpace' => 'Ruimte zoeken',
	'Menu:FindSpace+' => 'Hulpmiddel om IP-ruimte te zoeken en toe te kennen',
	'Menu:SubnetCalculator' => 'Subnetrekenmachine',
	'Menu:SubnetCalculator+' => 'Hulpmiddel om subnetparameters te berekenen op basis van een IP en een masker',
	'Menu:Options' => 'Parameters',
	'Menu:Options+' => 'Parameters',
	'Menu:Domain' => 'Domeinen',
	'Menu:Domain+' => 'Domeinnamen',
	'Menu:IPTemplate' => 'IP-sjablonen',
	'Menu:IPTemplate+' => 'IP-sjablonen',
	'Menu:IPMgmt:Typology' => 'Configuratie typologie IP-ruimte',
	'Menu:IPMgmt:Typology+' => '',

	'UI:IPMgmtWelcomeOverview:Title' => 'Mijn dashboard',

	// Menu separator in Action menus
	'UI:IPManagement:Action:MenuSeparator' => '<hr class="menu-separator"/>',
	'UI:IPManagement:Action:Error::WrongActionForClass' => 'Deze actie kan niet worden toegepast op deze objectklasse!',

//
// Management of IPBlocks
//
	// Creation Management
	'UI:IPManagement:Action:New:IPBlock:Reverted' => 'Het eerste IP van het subnetblok is hoger dan het laatste IP!',
	'UI:IPManagement:Action:New:IPBlock:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan %1$s voor organisatie %2$s!',
	'UI:IPManagement:Action:New:IPBlock:NotCIDRAligned' => 'Het blok is niet uitgelijnd op CIDR!',
	'UI:IPManagement:Action:New:IPBlock:NotInParent' => 'Het subnetblok ligt niet volledig binnen het geselecteerde bovenliggende blok!',
	'UI:IPManagement:Action:New:IPBlock:NameExist' => 'De naam van het subnetblok bestaat al!',
	'UI:IPManagement:Action:New:IPBlock:Collision0' => 'Het subnetblok bestaat al!',
	'UI:IPManagement:Action:New:IPBlock:Collision1' => 'Conflict tussen subnetblokken: het eerste IP behoort tot een bestaand blok!',
	'UI:IPManagement:Action:New:IPBlock:Collision2' => 'Conflict tussen subnetblokken: het laatste IP behoort tot een bestaand blok!',
	'UI:IPManagement:Action:Modify:IPBlock:ParentIdNull' => 'Onderliggende subnets van blok %1$s kunnen niet worden gekoppeld aan een niet-bestaand bovenliggend blok.',

	// Shrink action on subnet blocks
	'UI:IPManagement:Action:Shrink:IPBlock:Reverted' => 'Het nieuwe eerste IP van het subnetblok is hoger dan het nieuwe laatste IP!',
	'UI:IPManagement:Action:Shrink:IPBlock:IPOutOfBlock' => 'De nieuwe IP\'s liggen niet allemaal binnen het blok!',
	'UI:IPManagement:Action:Shrink:IPBlock:NoChange' => 'Er is geen wijziging gevraagd.',
	'UI:IPManagement:Action:Shrink:IPBlock:NotCIDRAligned' => 'Het blok is niet uitgelijnd op CIDR!',
	'UI:IPManagement:Action:Shrink:IPBlock:BlockAccrossBorder' => 'Een onderliggend subnetblok overschrijdt de nieuwe grenzen!',
	'UI:IPManagement:Action:Shrink:IPBlock:SubnetAccrossBorder' => 'Een subnet dat aan het blok gekoppeld is, overschrijdt de nieuwe grenzen!',
	'UI:IPManagement:Action:Shrink:IPBlock:SubnetBecomesOrhpean' => 'Onderliggende subnets hebben na het verkleinen geen bovenliggend blok meer!',
	'UI:IPManagement:Action:Shrink:IPBlock:Done' => '%1$s %2$s is verkleind.',

	// Split action on subnet blocks
	'UI:IPManagement:Action:Split:IPBlock:IPOutOfBlock' => 'Het splitsings-IP ligt buiten het blok!',
	'UI:IPManagement:Action:Split:IPBlock:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan %1$s!',
	'UI:IPManagement:Action:Split:IPBlock:NotCIDRAligned' => 'De blokken zijn niet uitgelijnd op CIDR!',
	'UI:IPManagement:Action:Split:IPBlock:BlockAccrossBorder' => 'Een onderliggend subnetblok overschrijdt de nieuwe grenzen!',
	'UI:IPManagement:Action:Split:IPBlock:SubnetAccrossBorder' => 'Een subnet dat aan het blok gekoppeld is, overschrijdt de nieuwe grenzen!',
	'UI:IPManagement:Action:Split:IPBlock:EmptyNewName' => 'De naam van het nieuwe subnetblok is leeg!',
	'UI:IPManagement:Action:Split:IPBlock:NameExist' => 'De naam van het nieuwe subnetblok bestaat al!',
	'UI:IPManagement:Action:Split:IPBlock:Done' => '%1$s %2$s is gesplitst.',

	// Expand action on subnet blocks
	'UI:IPManagement:Action:Expand:IPBlock:Reverted' => 'Het nieuwe eerste IP van het subnetblok is hoger dan het nieuwe laatste IP!',
	'UI:IPManagement:Action:Expand:IPBlock:IPOutOfBlock' => 'De nieuwe IP\'s liggen niet allemaal buiten het blok!',
	'UI:IPManagement:Action:Expand:IPBlock:NoChange' => 'Er is geen wijziging gevraagd.',
	'UI:IPManagement:Action:Expand:IPBlock:NotCIDRAligned' => 'Het blok is niet uitgelijnd op CIDR!',
	'UI:IPManagement:Action:Expand:IPBlock:BlockBiggerThanParent' => 'Het blok kan niet groter zijn dan het bovenliggende blok!',
	'UI:IPManagement:Action:Expand:IPBlock:DelegatedBlockAccrossBorder' => 'Het blok kan geen gedelegeerd blok overnemen!',
	'UI:IPManagement:Action:Expand:IPBlock:BlockAccrossBorder' => 'Een naastliggend subnetblok overschrijdt de nieuwe grenzen!',
	'UI:IPManagement:Action:Expand:IPBlock:SubnetAccrossBorder' => 'Een subnet dat aan het bovenliggende blok gekoppeld is, overschrijdt de nieuwe grenzen',
	'UI:IPManagement:Action:Expand:IPBlock:Done' => '%1$s %2$s is uitgebreid.',

	// Find Space action on subnet blocks
	'UI:IPManagement:Action:DoFindSpace:IPBlock:RequestedSpaceBiggerThanBlockSize' => 'Het IP-adres vanaf waar ruimte wordt gezocht, behoort tot subnetblok %1$s en de gevraagde ruimte is groter dan dat blok!',
	'UI:IPManagement:Action:DoFindSpace:IPBlock:NoSpaceFound' => 'Er is niet genoeg vrije ruimte in blok %1$s om aan je verzoek te voldoen!',
	'IPManagement:Action:DoFindSpace:IPBlock:IPToStartFrom' => 'vanaf IP %1$s',

	// Delegate action on subnet blocks
	'UI:IPManagement:Action:Delegate:IPBlock:NoChildOrg' => 'De organisatie van het blok heeft geen onderliggende organisaties!',
	'UI:IPManagement:Action:Delegate:IPBlock:NoOtherOrg' => 'Er is geen andere organisatie dan die van het blok!',
	'UI:IPManagement:Action:Delegate:IPBlock:IsDelegated' => 'Het blok is al gedelegeerd!',
	'UI:IPManagement:Action:Delegate:IPBlock:WrongLevelOfOrganization' => 'De delegatie kan alleen worden gewijzigd naar een zusterorganisatie!',
	'UI:IPManagement:Action:Delegate:IPBlock:NoChangeOfOrganization' => 'Er is geen wijziging gevraagd!',
	'UI:IPManagement:Action:Delegate:IPBlock:HasChildBlocks' => 'Het blok heeft onderliggende blokken!',
	'UI:IPManagement:Action:Delegate:IPBlock:HasChildSubnets' => 'Het blok heeft onderliggende subnets!',
	'UI:IPManagement:Action:Delegate:IPBlock:ConflictWithDelegatedBlockFromOtherOrg' => 'In dat bereik zijn al blokken gedelegeerd door andere organisaties!',
	'UI:IPManagement:Action:Delegate:IPBlock:ConflictWithBlocksOfTargetOrg' => 'Het blok conflicteert met een blok van de doelorganisatie!',
	'UI:IPManagement:Action:Delegate:IPBlock:ConflictWithBlocksOfParentOrg' => 'Het blok conflicteert met een blok van de hoofdorganisatie!',
	'UI:IPManagement:Action:Delegate:IPBlock:HasChildBlocksInParent' => 'Het blok heeft onderliggende blokken in de hoofdorganisatie!',
	'UI:IPManagement:Action:Delegate:IPBlock:HasChildSubnetsInParent' => 'Het blok heeft onderliggende subnets in de hoofdorganisatie!',

	// Undelegate action on subnet blocks
	'UI:IPManagement:Action:Undelegate:IPBlock:CannotBeUndelegated' => 'De delegatie van het blok kan niet worden ingetrokken: %1$s',
	'UI:IPManagement:Action:Undelegate:IPBlock:IsNotDelegated' => 'Het blok is niet gedelegeerd!',
	'UI:IPManagement:Action:Undelegate:IPBlock:HasChildBlocks' => 'Het blok heeft onderliggende blokken!',
	'UI:IPManagement:Action:Undelegate:IPBlock:HasChildSubnets' => 'Het blok heeft onderliggende subnets!',

	// Display pointers to previous and next blocks
	'UI:IPManagement:Action:DisplayPrevious:IPBlock' => 'Vorige',
	'UI:IPManagement:Action:DisplayNext:IPBlock' => 'Volgende',

//
// Management of IPv4Blocks
//
	// Display details of subnet blocks
	'UI:IPManagement:Action:Details:IPv4Block' => 'Details',
	'UI:IPManagement:Action:Details:IPv4Block+' => '',

	// Display list of subnet blocks
	'UI:IPManagement:Action:DisplayList:IPv4Block' => 'Lijst weergeven',
	'UI:IPManagement:Action:DisplayList:IPv4Block+' => '',
	'UI:IPManagement:Action:DisplayList:IPv4Block:PageTitle_Class' => 'IPv4-subnetblokken',
	'UI:IPManagement:Action:DisplayList:IPv4Block:Title_Class' => 'IPv4-subnetblokken',

	// Display tree of subnet blocks
	'UI:IPManagement:Action:DisplayTree:IPv4Block' => 'Boomstructuur weergeven',
	'UI:IPManagement:Action:DisplayTree:IPv4Block+' => '',
	'UI:IPManagement:Action:DisplayTree:IPv4Block:PageTitle_Class' => 'IPv4-subnetblokken',
	'UI:IPManagement:Action:DisplayTree:IPv4Block:Title_Class' => 'IPv4-subnetblokken',
	'UI:IPManagement:Action:DisplayTree:IPv4Block:OrgName' => 'Organisatie %1$s',

	// Shrink action on subnet blocks
	'UI:IPManagement:Action:Shrink:IPv4Block' => 'Verkleinen',
	'UI:IPManagement:Action:Shrink:IPv4Block+' => '',
	'UI:IPManagement:Action:Shrink:IPv4Block:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Shrink:IPv4Block:Summary+' => '',
	'UI:IPManagement:Action:Shrink:IPv4Block:PageTitle_Object_Class' => '%1$s - %2$s verkleinen',
	'UI:IPManagement:Action:Shrink:IPv4Block:Title_Class_Object' => '%1$s verkleinen: %2$s',
	'UI:IPManagement:Action:Shrink:IPv4Block:NewFirstIP' => 'Nieuw eerste IP van het blok:',
	'UI:IPManagement:Action:Shrink:IPv4Block:NewLastIP' => 'Nieuw laatste IP van het blok:',
	'UI:IPManagement:Action:Shrink:IPv4Block:IsDelegated' => 'Dit blok is gedelegeerd en kan daarom niet worden verkleind!',
	'UI:IPManagement:Action:Shrink:IPv4Block:CannotBeShrunk' => 'Het blok kan niet worden verkleind: %1$s',
	'UI:IPManagement:Action:Shrink:IPv4Block:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan %1$s!',
	'UI:IPManagement:Action:Shrink:IPv4Block:Done' => '%1$s %2$s is verkleind.',

	// Split action on subnet blocks
	'UI:IPManagement:Action:Split:IPv4Block' => 'Splitsen',
	'UI:IPManagement:Action:Split:IPv4Block+' => '',
	'UI:IPManagement:Action:Split:IPv4Block:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Split:IPv4Block:Summary+' => '',
	'UI:IPManagement:Action:Split:IPv4Block:PageTitle_Object_Class' => '%1$s - %2$s splitsen',
	'UI:IPManagement:Action:Split:IPv4Block:Title_Class_Object' => '%1$s splitsen: %2$s',
	'UI:IPManagement:Action:Split:IPv4Block:At' => 'Eerste IP van het nieuwe subnetblok:',
	'UI:IPManagement:Action:Split:IPv4Block:NameNewBlock' => 'Naam van het nieuwe subnetblok:',
	'UI:IPManagement:Action:Split:IPv4Block:IsDelegated' => 'Dit blok is gedelegeerd en kan daarom niet worden gesplitst!',
	'UI:IPManagement:Action:Split:IPv4Block:CannotBeSplit' => 'Het blok kan niet worden gesplitst: %1$s',
	'UI:IPManagement:Action:Split:IPv4Block:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan %1$s!',
	'UI:IPManagement:Action:Split:IPv4Block:Done' => '%1$s %2$s is gesplitst.',

	// Expand action on subnet blocks
	'UI:IPManagement:Action:Expand:IPv4Block' => 'Uitbreiden',
	'UI:IPManagement:Action:Expand:IPv4Block+' => '',
	'UI:IPManagement:Action:Expand:IPv4Block:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Expand:IPv4Block:Summary+' => '',
	'UI:IPManagement:Action:Expand:IPv4Block:PageTitle_Object_Class' => '%1$s - %2$s uitbreiden',
	'UI:IPManagement:Action:Expand:IPv4Block:Title_Class_Object' => '%1$s uitbreiden: %2$s',
	'UI:IPManagement:Action:Expand:IPv4Block:NewFirstIP' => 'Nieuw eerste IP van het blok:',
	'UI:IPManagement:Action:Expand:IPv4Block:NewLastIP' => 'Nieuw laatste IP van het blok:',
	'UI:IPManagement:Action:Expand:IPv4Block:IsDelegated' => 'Dit blok is gedelegeerd en kan daarom niet worden uitgebreid!',
	'UI:IPManagement:Action:Expand:IPv4Block:CannotBeExpanded' => 'Het blok kan niet worden uitgebreid: %1$s',
	'UI:IPManagement:Action:Expand:IPv4Block:SmallerThanMinSize' => 'De grootte van het blok mag niet kleiner zijn dan %1$s!',
	'UI:IPManagement:Action:Expand:IPv4Block:Done' => '%1$s %2$s is uitgebreid.',

	// List space action on subnet blocks
	'UI:IPManagement:Action:ListSpace:IPv4Block' => 'Ruimte weergeven',
	'UI:IPManagement:Action:ListSpace:IPv4Block:PageTitle_Object_Class' => '%1$s - Ruimte',
	'UI:IPManagement:Action:ListSpace:IPv4Block:Title_Class_Object' => 'Ruimte binnen %1$s: %2$s',
	'UI:IPManagement:Action:ListSpace:IPv4Block:FreeSpace' => 'Vrij [%1$s - %2$s] - %3$s IP\'s - %4$.2f %%',
	'UI:IPManagement:Action:ListSpace:IPv4Block:FreeSpaceNoPercent' => 'Vrij [%1$s - %2$s] - %3$s IP\'s',

	// Find Space action on subnet blocks
	'UI:IPManagement:Action:FindSpace:IPv4Block' => 'Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv4Block:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv4Block:Title_Class_Object' => 'Ruimte zoeken binnen %1$s: %2$s',
	'UI:IPManagement:Action:FindSpace:IPv4Block:SizeOfSpace' => 'Grootte van de te zoeken ruimte:',
	'UI:IPManagement:Action:FindSpace:IPv4Block:MaxNumberOfOffers' => 'Maximaal aantal voorstellen:',

	// Do find Space action on subnet blocks
	'UI:IPManagement:Action:DoFindSpace:IPv4Block' => 'Gevonden ruimte',
	'UI:IPManagement:Action:DoFindSpace:IPv4Block:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:DoFindSpace:IPv4Block:Title_Class_Object' => 'Gevonden ruimte binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoFindSpace:IPv4Block:Summary' => 'Eerste %1$s /%2$s binnen ',
	'UI:IPManagement:Action:DoFindSpace:IPv4Block:CreateAsBlock' => 'Aanmaken als onderliggend blok',
	'UI:IPManagement:Action:DoFindSpace:IPv4Block:CreateAsSubnet' => 'Aanmaken als subnet',

	// Delegate action on subnet blocks
	'UI:IPManagement:Action:Delegate:IPv4Block' => 'Delegeren',
	'UI:IPManagement:Action:Delegate:IPv4Block:PageTitle_Object_Class' => '%1$s - Delegeren',
	'UI:IPManagement:Action:Delegate:IPv4Block:Title_Class_Object' => '%1$s %2$s delegeren aan organisatie',
	'UI:IPManagement:Action:Delegate:IPv4Block:ChildBlock' => 'Organisatie waaraan het blok wordt gedelegeerd:',
	'UI:IPManagement:Action:Delegate:IPv4Block:NoChildOrg' => 'De organisatie van het blok heeft geen onderliggende organisaties, daarom kan het blok niet worden gedelegeerd!',
	'UI:IPManagement:Action:Delegate:IPv4Block:NoOtherOrg' => 'Er is geen andere organisatie dan die van het blok!',
	'UI:IPManagement:Action:Delegate:IPv4Block:IsDelegated' => 'Het blok is al gedelegeerd!',
	'UI:IPManagement:Action:Delegate:IPv4Block:CannotBeDelegated' => 'Het blok kan niet worden gedelegeerd: %1$s',
	'UI:IPManagement:Action:Delegate:IPv4Block:Done' => '%1$s %2$s is gedelegeerd.',

	// Undelegate action on subnet blocks
	'UI:IPManagement:Action:Undelegate:IPv4Block:CannotBeUndelegated' => 'De delegatie van het blok kan niet worden ingetrokken: %1$s',
	'UI:IPManagement:Action:Undelegate:IPv4Block' => 'Delegatie intrekken',
	'UI:IPManagement:Action:Undelegate:IPv4Block:PageTitle_Object_Class' => '%1$s - Delegatie intrekken',
	'UI:IPManagement:Action:Undelegate:IPv4Block:Done' => 'De delegatie van %1$s %2$s is ingetrokken.',

//
// Management of Subnets
//
	// Creation Management
	'UI:IPManagement:Action:New:IPSubnet:IpCannotChange' => 'Het subnet-IP kan niet worden gewijzigd! ',
	'UI:IPManagement:Action:New:IPSubnet:MaskCannotChange' => 'Het subnetmasker kan niet worden gewijzigd!',
	'UI:IPManagement:Action:New:IPSubnet:IpIncorrect' => 'Het subnet-IP komt niet overeen met het masker!',
	'UI:IPManagement:Action:New:IPSubnet:NotInBlock' => 'Het subnet ligt niet binnen het geselecteerde blok!',
	'UI:IPManagement:Action:New:IPSubnet:Collision0' => 'Het subnet bestaat al!',
	'UI:IPManagement:Action:New:IPSubnet:Collision1' => 'Conflict tussen subnets: het subnet-IP behoort tot een bestaand subnet!',
	'UI:IPManagement:Action:New:IPSubnet:Collision2' => 'Conflict tussen subnets: het broadcast-IP behoort tot een bestaand subnet!',
	'UI:IPManagement:Action:New:IPSubnet:Collision3' => 'Conflict tussen subnets: het nieuwe subnet omvat een bestaand subnet!',
	'UI:IPManagement:Action:New:IPSubnet:GatewayOutOfSubnet' => 'Het gateway-IP ligt niet binnen de grenzen van het subnet!',

	// Subnet calculator
	'UI:IPManagement:Action:Calculator:IPSubnet' => 'Subnetrekenmachine',
	'UI:IPManagement:Action:Calculator:IPSubnet:SelectSubnetType' => 'Selecteer het type subnet',
	'UI:IPManagement:Action:DoCalculator:IPSubnet:SelectCreation' => 'Je kunt de bijbehorende subnetblokken of subnets registreren:',
	'UI:IPManagement:Action:DoCalculator:IPSubnet:CreateSubnet' => 'Het subnet aanmaken',
	'UI:IPManagement:Action:DoCalculator:IPSubnet:CannotCreateSubnet:MaskIsToSmall' => 'Het masker is te klein: het subnet kan niet worden aangemaakt!',
	'UI:IPManagement:Action:DoCalculator:IPSubnet:CreateBlock' => 'Het subnetblok aanmaken',
	'UI:IPManagement:Action:DoCalculator:IPSubnet:CannotCreateBlock:MaskIsToBig' => 'Het masker is te groot: het subnetblok kan niet worden aangemaakt!',

	// Display pointers to previous and next Subnets
	'UI:IPManagement:Action:DisplayPrevious:IPSubnet' => 'Vorige',
	'UI:IPManagement:Action:DisplayNext:IPSubnet' => 'Volgende',

//
// Management of IPv4 Subnets
//
	// Display details of subnet
	'UI:IPManagement:Action:Details:IPv4Subnet' => 'Details',
	'UI:IPManagement:Action:Details:IPv4Subnet+' => '',

	// Display list of subnets
	'UI:IPManagement:Action:DisplayList:IPv4Subnet' => 'Lijst weergeven',
	'UI:IPManagement:Action:DisplayList:IPv4Subnet+' => '',
	'UI:IPManagement:Action:DisplayList:IPv4Subnet:PageTitle_Class' => 'IPv4-subnets',
	'UI:IPManagement:Action:DisplayList:IPv4Subnet:Title_Class' => 'IPv4-subnets',

	// Display tree of subnets
	'UI:IPManagement:Action:DisplayTree:IPv4Subnet' => 'Boomstructuur weergeven',
	'UI:IPManagement:Action:DisplayTree:IPv4Subnet+' => '',
	'UI:IPManagement:Action:DisplayTree:IPv4Subnet:PageTitle_Class' => 'IPv4-subnets',
	'UI:IPManagement:Action:DisplayTree:IPv4Subnet:Title_Class' => 'IPv4-subnets',
	'UI:IPManagement:Action:DisplayTree:IPv4Subnet:OrgName' => 'Organisatie %1$s',

	// Find space action on subnets
	'UI:IPManagement:Action:FindSpace:IPv4Subnet' => 'Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv4Subnet:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:FindSpace:IPv4Subnet:Title_Class_Object' => 'IP-ruimte zoeken binnen %1$s: %2$s',
	'UI:IPManagement:Action:FindSpace:IPv4Subnet:SizeTooSmall' => 'Het subnet is te klein om er ruimte in te zoeken. Annuleer deze actie!',
	'UI:IPManagement:Action:FindSpace:IPv4Subnet:SizeOfRange' => 'Grootte van de te zoeken ruimte:',
	'UI:IPManagement:Action:FindSpace:IPv4Subnet:MaxNumberOfOffers' => 'Maximaal aantal voorstellen:',

	// Do find Space action on subnet
	'UI:IPManagement:Action:DoFindSpace:IPv4Subnet' => 'Gevonden ruimte',
	'UI:IPManagement:Action:DoFindSpace:IPv4Subnet:PageTitle_Object_Class' => '%1$s - Ruimte zoeken',
	'UI:IPManagement:Action:DoFindSpace:IPv4Subnet:Title_Class_Object' => 'Ruimte binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoFindSpace:IPv4Subnet:Summary' => 'Eerste %1$s vrije bereiken van %2$s IP\'s binnen het subnet',
	'UI:IPManagement:Action:DoFindSpace:IPv4Subnet:RangeEmpty' => 'De gevraagde ruimte is nul! Probeer een grotere waarde.',
	'UI:IPManagement:Action:DoFindSpace:IPv4Subnet:RangeTooBig' => 'De gevraagde ruimte past niet binnen het subnet! Probeer een kleinere waarde.',
	'UI:IPManagement:Action:DoFindSpace:IPv4Subnet:CreateAsRange' => 'Aanmaken als IP-bereik',

	// List IPs action on subnets
	'UI:IPManagement:Action:ListIps:IPv4Subnet' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:ListIps:IPv4Subnet:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:ListIps:IPv4Subnet:Title_Class_Object' => 'Lijst van IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:ListIps:IPv4Subnet:Subtitle_ListRange' => 'Het subnet is te groot om alle IP\'s in één keer weer te geven. Selecteer een bereik om weer te geven:',
	'UI:IPManagement:Action:ListIps:IPv4Subnet:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:ListIps:IPv4Subnet:LastIP' => 'Laatste IP van de lijst',

	// Do list IPs action on subnet
	'UI:IPManagement:Action:DoListIps:IPv4Subnet' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:DoListIps:IPv4Subnet:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:DoListIps:IPv4Subnet:Title_Class_Object' => 'Gedeeltelijke lijst van IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoListIps:IPv4Subnet:CannotBeListed' => 'De IP\'s kunnen niet worden weergegeven: %1$s',
	'UI:IPManagement:Action:DoListIps:IPv4Subnet:FirstIPOutOfSubnet' => 'Het eerste IP ligt buiten het subnet!',
	'UI:IPManagement:Action:DoListIps:IPv4Subnet:LastIPOutOfSubnet' => 'Het laatste IP ligt buiten het subnet!',
	'UI:IPManagement:Action:DoListIps:IPv4Subnet:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

	// Shrink action on subnets
	'UI:IPManagement:Action:Shrink:IPv4Subnet' => 'Verkleinen',
	'UI:IPManagement:Action:Shrink:IPv4Subnet+' => '',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:Summary+' => '',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:PageTitle_Object_Class' => '%1$s - %2$s verkleinen',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:Title_Class_Object' => '%1$s verkleinen: %2$s',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:CannotBeShrunk' => 'Het subnet kan niet worden verkleind: %1$s',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:SizeTooSmall' => 'Het subnet is te klein om te worden verkleind!',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:SizeTooSmallBy' => 'Het subnet is te klein om met factor %1$s te worden verkleind!',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:IPRangeInTheMiddle' => 'Bereik <b>%1$s [%2$s - %3$s]</b> overschrijdt de nieuwe grenzen van het subnet. Verkleinen is niet mogelijk!',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:IPRangeDropped' => 'Bereik <b>%1$s [%2$s - %3$s]</b> zou buiten het subnet vallen. Verkleinen is niet mogelijk!',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:Done' => '%1$s %2$s is verkleind met factor %3$s.',
	'UI:IPManagement:Action:Shrink:IPv4Subnet:By' => 'Verkleinen met factor:',

	// Split action on subnets
	'UI:IPManagement:Action:Split:IPv4Subnet' => 'Splitsen',
	'UI:IPManagement:Action:Split:IPv4Subnet+' => '',
	'UI:IPManagement:Action:Split:IPv4Subnet:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Split:IPv4Subnet:Summary+' => '',
	'UI:IPManagement:Action:Split:IPv4Subnet:PageTitle_Object_Class' => '%1$s - %2$s splitsen',
	'UI:IPManagement:Action:Split:IPv4Subnet:Title_Class_Object' => '%1$s splitsen: %2$s',
	'UI:IPManagement:Action:Split:IPv4Subnet:CannotBeSplit' => 'Het subnet kan niet worden gesplitst: %1$s',
	'UI:IPManagement:Action:Split:IPv4Subnet:SizeTooSmall' => 'Het subnet is te klein om te worden gesplitst!',
	'UI:IPManagement:Action:Split:IPv4Subnet:SizeTooSmallBy' => 'Het subnet is te klein om in %1$s te worden gesplitst!',
	'UI:IPManagement:Action:Split:IPv4Subnet:IPRangeInTheMiddle' => 'Bereik <b>%1$s [%2$s - %3$s]</b> overschrijdt de nieuwe grenzen van het subnet. Splitsen is niet mogelijk!',
	'UI:IPManagement:Action:Split:IPv4Subnet:Done' => '%1$s %2$s is gesplitst in %3$s.',
	'UI:IPManagement:Action:Split:IPv4Subnet:In' => 'Splitsen in:',

	// Expand action on subnets
	'UI:IPManagement:Action:Expand:IPv4Subnet' => 'Uitbreiden',
	'UI:IPManagement:Action:Expand:IPv4Subnet+' => '',
	'UI:IPManagement:Action:Expand:IPv4Subnet:Summary' => 'Samenvatting',
	'UI:IPManagement:Action:Expand:IPv4Subnet:Summary+' => '',
	'UI:IPManagement:Action:Expand:IPv4Subnet:PageTitle_Object_Class' => '%1$s - %2$s uitbreiden',
	'UI:IPManagement:Action:Expand:IPv4Subnet:Title_Class_Object' => '%1$s uitbreiden: %2$s',
	'UI:IPManagement:Action:Expand:IPv4Subnet:CannotBeExpanded' => 'Het subnet kan niet worden uitgebreid: %1$s',
	'UI:IPManagement:Action:Expand:IPv4Subnet:SizeTooBig' => 'Het subnet is te groot om te worden uitgebreid!',
	'UI:IPManagement:Action:Expand:IPv4Subnet:SizeTooBigBy' => 'Het subnet is te groot om met factor %1$s te worden uitgebreid!',
	'UI:IPManagement:Action:Expand:IPv4Subnet:NotInIPBlock' => 'Het blok waarin het subnet zich bevindt, is te klein voor het uitgebreide subnet!',
	'UI:IPManagement:Action:Expand:IPv4Subnet:Done' => '%1$s %2$s is uitgebreid met factor %3$s',
	'UI:IPManagement:Action:Expand:IPv4Subnet:By' => 'Uitbreiden met factor:',

	// CSV Export action on subnets
	'UI:IPManagement:Action:CsvExportIps:IPv4Subnet' => 'IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:CsvExportIps:IPv4Subnet:PageTitle_Object_Class' => '%1$s - %2$s CSV-export van IP\'s',
	'UI:IPManagement:Action:CsvExportIps:IPv4Subnet:Title_Class_Object' => 'CSV-export van de IP\'s van %1$s: %2$s',
	'UI:IPManagement:Action:CsvExportIps:IPv4Subnet:Subtitle_ListRange' => 'Het subnet is te groot om alle IP\'s in één keer te exporteren. Selecteer een bereik om weer te geven:',
	'UI:IPManagement:Action:CsvExportIps:IPv4Subnet:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:CsvExportIps:IPv4Subnet:LastIP' => 'Laatste IP van de lijst',

	// Do CSV export IPs action on subnet
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Subnet' => 'IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Subnet:PageTitle_Object_Class' => '%1$s - %2$s CSV-export van IP\'s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Subnet:Title_Class_Object' => 'Gedeeltelijke CSV-export van de IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Subnet:CannotBeListed' => 'De IP\'s kunnen niet worden weergegeven: %1$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Subnet:FirstIPOutOfSubnet' => 'Het eerste IP ligt buiten het subnet!',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Subnet:LastIPOutOfSubnet' => 'Het laatste IP ligt buiten het subnet!',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Subnet:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

	// Subnet calculator
	'UI:IPManagement:Action:Calculator:IPv4Subnet' => 'Subnetrekenmachine',
	'UI:IPManagement:Action:Calculator:IPv4Subnet:PageTitle_Object_Class' => 'Rekenmachine %2$s',
	'UI:IPManagement:Action:Calculator:IPv4Subnet:Title_Class_Object' => 'Rekenmachine voor %1$s',
	'UI:IPManagement:Action:Calculator:IPv4Subnet:IP' => 'IP-adres',
	'UI:IPManagement:Action:Calculator:IPv4Subnet:Mask' => 'Masker',
	'UI:IPManagement:Action:Calculator:IPv4Subnet:CIDR' => 'CIDR',

	// Do Subnet calculator
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet' => 'Subnetrekenmachine',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:PageTitle_Object_Class' => 'Rekenmachine %2$s',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:Title_Class_Object' => '%1$s - Resultaat van de rekenmachine',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:IP' => 'IP-adres',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:Mask' => 'Masker',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:CIDR' => 'CIDR',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:SubnetIP' => 'Subnet-IP',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:Wildcard' => 'Wildcardmasker',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:BroadcastIP' => 'Broadcast-IP',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:IPNumber' => 'Aantal IP\'s',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:UsableHosts' => 'Aantal bruikbare hosts',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:PreviousSubnet' => 'Vorig subnet-IP',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:PreviousSubnet:NA' => 'Niet van toepassing',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:NextSubnet' => 'Volgend subnet-IP',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:NextSubnet:NA' => 'Niet van toepassing',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:CannotRun' => 'De subnetrekenmachine kan niet worden uitgevoerd: %1$s',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:EnterMaskOrCIDR' => 'Voer een masker of een CIDR in!',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:WrongMask' => 'Het masker is ongeldig!',
	'UI:IPManagement:Action:DoCalculator:IPv4Subnet:WrongCIDR' => 'De CIDR is ongeldig!',

	// Explode FQDN to fill shortname and domain_id attributes
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Subnet:CannotBeExploded' => 'De FQDN kan niet worden opgesplitst in een korte naam en een domeinnaam',
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Subnet:PageTitle_Object_Class' => 'FQDN opsplitsen',
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Subnet:Done' => 'De FQDN is opgesplitst voor %1$s %2$s',

//
// Management of IP ranges
//
	// Creation and Update Management
	'UI:IPManagement:Action:New:IPRange:NameExist' => 'De naam van het bereik bestaat al binnen het subnet!',
	'UI:IPManagement:Action:New:IPRange:Reverted' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',
	'UI:IPManagement:Action:New:IPRange:NotInSubnet' => 'Het IP-bereik ligt niet binnen het geselecteerde subnet!',
	'UI:IPManagement:Action:New:IPRange:Collision0' => 'Het IP-bereik bestaat al!',
	'UI:IPManagement:Action:New:IPRange:Collision1' => 'Conflict tussen bereiken: het eerste IP behoort tot een bestaand bereik!',
	'UI:IPManagement:Action:New:IPRange:Collision2' => 'Conflict tussen bereiken: het laatste IP behoort tot een bestaand bereik!',
	'UI:IPManagement:Action:New:IPRange:Collision3' => 'Conflict tussen bereiken: het nieuwe bereik omvat een bestaand bereik!',
	'UI:IPManagement:Action:Update:IPRange:NonDHCPRangeWithServers' => 'Alleen DHCP-bereiken kunnen aan DHCP-servers worden gekoppeld!',
	'UI:IPManagement:Action:New:lnkFunctionalCIToIPRange:WrongCIClass' => 'Een DHCP-server kan alleen van de klasse NAS, Netwerkapparaat, Server of Virtuele machine zijn!',

	// Display pointers to previous and next Ranges
	'UI:IPManagement:Action:DisplayPrevious:IPRange' => 'Vorige',
	'UI:IPManagement:Action:DisplayNext:IPRange' => 'Volgende',

//
// Management of IPv4 ranges
//
	// Display details of IP Range
	'UI:IPManagement:Action:Details:IPv4Range' => 'Details',
	'UI:IPManagement:Action:Details:IPv4Range+' => '',

	// List IPs action on IP Ranges
	'UI:IPManagement:Action:ListIps:IPv4Range' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:ListIps:IPv4Range:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:ListIps:IPv4Range:Title_Class_Object' => 'Lijst van IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:ListIps:IPv4Range:Subtitle_ListRange' => 'Het bereik is te groot om alle IP\'s in één keer weer te geven. Selecteer een deelbereik om weer te geven:',
	'UI:IPManagement:Action:ListIps:IPv4Range:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:ListIps:IPv4Range:LastIP' => 'Laatste IP van de lijst',

	// Do list IPs action on IP Ranges
	'UI:IPManagement:Action:DoListIps:IPv4Range' => 'IP\'s weergeven en kiezen',
	'UI:IPManagement:Action:DoListIps:IPv4Range:PageTitle_Object_Class' => '%1$s - IP\'s',
	'UI:IPManagement:Action:DoListIps:IPv4Range:Title_Class_Object' => 'Gedeeltelijke lijst van IP\'s binnen %1$s: %2$s',
	'UI:IPManagement:Action:DoListIps:IPv4Range:CannotBeListed' => 'Het bereik kan niet worden weergegeven: %1$s',
	'UI:IPManagement:Action:DoListIps:IPv4Range:FirstIPOutOfRange' => 'Het eerste IP ligt buiten het bereik!',
	'UI:IPManagement:Action:DoListIps:IPv4Range:LastIPOutOfRange' => 'Het laatste IP ligt buiten het bereik!',
	'UI:IPManagement:Action:DoListIps:IPv4Range:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

	// CSV Export action on IP Ranges
	'UI:IPManagement:Action:CsvExportIps:IPv4Range' => 'CSV-export van IP\'s',
	'UI:IPManagement:Action:CsvExportIps:IPv4Range:PageTitle_Object_Class' => '%1$s - %2$s CSV-export van IP\'s',
	'UI:IPManagement:Action:CsvExportIps:IPv4Range:Title_Class_Object' => 'CSV-export van de IP\'s van %1$s: %2$s',
	'UI:IPManagement:Action:CsvExportIps:IPv4Range:Subtitle_ListRange' => 'Het bereik is te groot om alle IP\'s in één keer te exporteren. Selecteer een deelbereik om te exporteren:',
	'UI:IPManagement:Action:CsvExportIps:IPv4Range:FirstIP' => 'Eerste IP van de lijst',
	'UI:IPManagement:Action:CsvExportIps:IPv4Range:LastIP' => 'Laatste IP van de lijst',

	// Do CSV Export IPs action on IP Ranges
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Range' => 'IP\'s exporteren naar CSV',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Range:PageTitle_Object_Class' => '%1$s - %2$s CSV-export van IP\'s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Range:Title_Class_Object' => 'Gedeeltelijke CSV-export van de IP\'s van %1$s: %2$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Range:CannotBeListed' => 'Het bereik kan niet worden geëxporteerd: %1$s',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Range:FirstIPOutOfRange' => 'Het eerste IP ligt buiten het bereik!',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Range:LastIPOutOfRange' => 'Het laatste IP ligt buiten het bereik!',
	'UI:IPManagement:Action:DoCsvExportIps:IPv4Range:FirstIpBiggerThanLastIp' => 'Het eerste IP van het bereik is hoger dan het laatste IP!',

	// Explode FQDN to fill shortname and domain_id attributes
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Range:CannotBeExploded' => 'De FQDN kan niet worden opgesplitst in een korte naam en een domeinnaam',
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Range:PageTitle_Object_Class' => 'FQDN opsplitsen',
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Range:Done' => 'De FQDN is opgesplitst voor %1$s %2$s',

//
// Management of IP Addresses
//
	// Creation Management
	'UI:IPManagement:Action:New:IPAddress:IPNameCollision' => 'De korte naam bestaat al binnen het domein!',

	'UI:IPManagement:Action:New:IPAddress:IPCollision' => 'Het IP bestaat al!',
	'UI:IPManagement:Action:New:IPAddress:NotInRange' => 'Het IP behoort niet tot het IP-bereik!',
	'UI:IPManagement:Action:New:IPAddress:NotInSubnet' => 'Het IP behoort niet tot het subnet!',
	'UI:IPManagement:Action:New:IPAddress:IPPings' => 'Het IP reageert op ping! ',
	'UI:IPManagement:Action:New:IPAddress:NatIPsAretheSame' => 'Een IP kan niet naar zichzelf worden genat! ',

	// Allocation to CI / Unallocation from CI
	'UI:IPManagement:Action:AllocateIP:IPAddress' => 'Adres toekennen aan CI',
	'UI:IPManagement:Action:UnAllocateIP:IPAddress' => 'Toekenning van adres aan alle CI\'s opheffen',
	'UI:IPManagement:Action:Allocate:IPAddress:Class' => 'Doelklasse',
	'UI:IPManagement:Action:Allocate:IPAddress:CI' => 'Functioneel CI',
	'UI:IPManagement:Action:Allocate:IPAddress:IPAttribute' => 'IP-attribuut',
	'UI:IPManagement:Action:Allocate:IPAddress:NoCI' => 'Er zijn in deze organisatie geen CI\'s met IP-adresattributen!',
	'UI:IPManagement:Action:Allocate:IPAddress:CannotAllocateCI' => 'Kan het CI niet aan het IP toekennen: %1$s',
	'UI:IPManagement:Action:Allocate:IPAddress:CIDoesNotExist' => 'Het functionele CI bestaat niet!',
	'UI:IPManagement:Action:Allocate:IPAddress:AttributeIsReadOnly' => 'Het attribuut van het CI is alleen-lezen!',
	'UI:IPManagement:Action:Allocate:IPAddress:AttributeIsSynchronized' => 'Het attribuut van het CI wordt beheerd door synchronisatie %1$s!',
	'UI:IPManagement:Action:Allocate:IPAddress:FQDNIsConflicting' => 'De nieuwe FQDN conflicteert met de regels voor dubbele namen in de configuratie',
	'UI:IPManagement:Action:Allocate:IPAddress:IPAlreadyAllocated' => 'Het adres is al toegekend!',
	'UI:IPManagement:Action:Unallocate:IPAddress:CannotBeUnallocated' => 'De toekenning van het adres kan niet worden opgeheven: %1$s',
	'UI:IPManagement:Action:UnAllocate:IPAddress:IPNotAllocated' => 'Het IP is niet toegekend!',
	'UI:IPManagement:Action:UnAllocate:IPAddress:AttributeIsReadOnly' => 'Het IP is gekoppeld aan een CI-attribuut dat alleen-lezen is!',
	'UI:IPManagement:Action:UnAllocate:IPAddress:AttributeIsSynchronized' => 'Het IP is gekoppeld aan een CI-attribuut dat door een synchronisatie wordt beheerd!',

	// List IPs
	'UI:IPManagement:Action:ListIPs:IPAddress:Ping' => 'PING',
	'UI:IPManagement:Action:ListIPs:IPAddress:Scan' => 'SCAN',
	'UI:IPManagement:Action:ListIPs:IPAddress:Nslookup' => 'NSLOOKUP',

	// Explode FQDN to fill shortname and domain_id attributes
	'UI:IPManagement:Action:ExplodeFQDN:IPAddress:FQDNAttributeDoesNotExist' => 'Attribuut %1$s is geen attribuut van een IP-adres!',

	// Display pointers to previous and next IPs
	'UI:IPManagement:Action:DisplayPrevious:IPAddress' => 'Vorige',
	'UI:IPManagement:Action:DisplayNext:IPAddress' => 'Volgende',

//
// Management of IPv4 Addresses
//
	// Allocation to CI / Unallocation from CI
	'UI:IPManagement:Action:Allocate:IPv4Address' => 'Adres toekennen aan CI',
	'UI:IPManagement:Action:Allocate:IPv4Address:PageTitle_Object_Class' => 'IP toekennen',
	'UI:IPManagement:Action:Allocate:IPv4Address:Title_Class_Object' => '%1$s %2$s toekennen aan CI',
	'UI:IPManagement:Action:Allocate:IPv4Address:Done' => '%1$s %2$s is toegekend.',
	'UI:IPManagement:Action:Allocate:IPv4Address:IPAlreadyAllocated' => 'Het adres is al toegekend!',
	'UI:IPManagement:Action:UnAllocate:IPv4Address' => 'Toekenning van adres aan alle CI\'s opheffen',
	'UI:IPManagement:Action:Unallocate:IPv4Address:PageTitle_Object_Class' => 'Toekenning IP opheffen',
	'UI:IPManagement:Action:Unallocate:IPv4Address:Done' => 'De toekenning van %1$s %2$s is opgeheven.',
	'UI:IPManagement:Action:UnAllocate:IPv4Address:IPNotAllocated' => 'Het adres is niet toegekend!',

	// Explode FQDN to fill shortname and domain_id attributes
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Address:CannotBeExploded' => 'De FQDN kan niet worden opgesplitst in een korte naam en een domeinnaam',
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Address:PageTitle_Object_Class' => 'FQDN opsplitsen',
	'UI:IPManagement:Action:ExplodeFQDN:IPv4Address:Done' => 'De FQDN is opgesplitst voor %1$s %2$s',

//
// Management of Domains
//
	// Creation Management
	'UI:IPManagement:Action:New:Domain:NameCollision' => 'De domeinnaam bestaat al!',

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

//
// Generic actions
//
	// Find space action on subnets
	'UI:IPManagement:Action:FindSpace' => 'IP-ruimte zoeken en toekennen',
	'UI:IPManagement:Action:FindSpace:Organization' => 'Organisatie',
	'UI:IPManagement:Action:FindSpace:SpaceType' => 'Type ruimte',
	'UI:IPManagement:Action:FindSpace:IPv4Space' => 'IPv4-ruimte',
	'UI:IPManagement:Action:FindSpace:IPv6Space' => 'IPv6-ruimte',
	'UI:IPManagement:Action:FindIPv4Space' => 'IPv4-ruimte zoeken en toekennen',
	'UI:IPManagement:Action:FindIPv6Space' => 'IPv6-ruimte zoeken en toekennen',
	'UI:IPManagement:Action:FindSpace:FirstIP' => 'Vanaf IP-adres:',
	'UI:IPManagement:Action:FindSpace:SpaceSize' => 'Grootte van de te zoeken ruimte:',
	'UI:IPManagement:Action:FindSpace:MaxNumberOfOffers' => 'Maximaal aantal voorstellen:',

));
