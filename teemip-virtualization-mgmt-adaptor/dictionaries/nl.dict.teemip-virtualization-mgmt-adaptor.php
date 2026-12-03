<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//
// Class: VirtualMachine
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VirtualMachine/Attribute:managementip_id' => 'IP',
	'Class:VirtualMachine/Attribute:managementip_id+' => '',
	'Class:VirtualMachine/Attribute:managementip_name' => 'Naam IP',
	'Class:VirtualMachine/Attribute:managementip_name+' => '',
	'Class:VirtualMachine/Tab:ipaddresses_list' => 'IP\'s van interfaces',
	'Class:VirtualMachine/Tab:ipaddresses_list+' => 'Lijst van alle IP-adressen die gehost worden door alle logische interfaces gekoppeld aan het CI',
));

//
// Class: Hypervisor
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Hypervisor/Tab:physicalinterfaces_list' => 'Netwerkinterfaces',
	'Class:Hypervisor/Tab:physicalinterfaces_list+' => 'Lijst van de fysieke netwerkinterfaces die gehost worden door de server van de hypervisor',
	'Class:Hypervisor/Tab:ipaddresses_list' => 'IP\'s van interfaces',
	'Class:Hypervisor/Tab:ipaddresses_list+' => 'Lijst van alle IP-adressen die gehost worden door alle IP-interfaces gekoppeld aan het CI',
));

//
// Class: LogicalInterface
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:LogicalInterface/Attribute:vlans_list' => 'VLAN\'s',
	'Class:LogicalInterface/Attribute:vlans_list+' => '',
	'Class:LogicalInterface/Attribute:vrfs_list' => 'VRF\'s',
	'Class:LogicalInterface/Attribute:vrfs_list+' => '',
	'Class:LogicalInterface/Attribute:status' => 'Status',
	'Class:LogicalInterface/Attribute:status+' => '',
	'Class:LogicalInterface/Attribute:status/Value:active' => 'Actief',
	'Class:LogicalInterface/Attribute:status/Value:active+' => '',
	'Class:LogicalInterface/Attribute:status/Value:inactive' => 'Inactief',
	'Class:LogicalInterface/Attribute:status/Value:inactive+' => '',
));

//
// Class: VLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VLAN/Attribute:logicalinterfaces_list' => 'Logische netwerkinterfaces',
	'Class:VLAN/Attribute:logicalinterfaces_list+' => 'Lijst van alle logische netwerkinterfaces gekoppeld aan het VLAN',
));

//
// Class: VRF
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:VRF/Attribute:logicalinterfaces_list' => 'Logische netwerkinterfaces',
	'Class:VRF/Attribute:logicalinterfaces_list+' => 'Lijst van alle logische netwerkinterfaces gekoppeld aan de VRF',
));

//
// Class: lnkLogicalInterfaceToVLAN
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkLogicalInterfaceToVLAN' => 'Koppeling Logische interface / VLAN',
	'Class:lnkLogicalInterfaceToVLAN+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Name' => '%1$s / %2$s',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_id' => 'Logische interface',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_id+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_name' => 'Naam logische interface',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_name+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_device_id' => 'Apparaat',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_device_id+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_device_name' => 'Naam apparaat',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:logicalinterface_device_name+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:vlan_id' => 'VLAN',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:vlan_id+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:vlan_tag' => 'VLAN-tag',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:vlan_tag+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:mode' => 'Modus',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:mode+' => 'Modus tagged of untagged',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:mode/Value:tagged' => 'Tagged',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:mode/Value:tagged+' => '',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:mode/Value:untagged' => 'Untagged',
	'Class:lnkLogicalInterfaceToVLAN/Attribute:mode/Value:untagged+' => '',
));

//
// Class: lnkLogicalInterfaceToVRF
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkLogicalInterfaceToVRF' => 'Koppeling Logische interface / VRF',
	'Class:lnkLogicalInterfaceToVRF+' => '',
	'Class:lnkLogicalInterfaceToVRF/Name' => '%1$s / %2$s',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_id' => 'Logische interface',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_id+' => '',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_name' => 'Naam logische interface',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_name+' => '',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_device_id' => 'Apparaat',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_device_id+' => '',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_device_name' => 'Naam apparaat',
	'Class:lnkLogicalInterfaceToVRF/Attribute:logicalinterface_device_name+' => '',
	'Class:lnkLogicalInterfaceToVRF/Attribute:vrf_id' => 'VRF',
	'Class:lnkLogicalInterfaceToVRF/Attribute:vrf_id+' => '',
	'Class:lnkLogicalInterfaceToVRF/Attribute:vrf_name' => 'Naam VRF',
	'Class:lnkLogicalInterfaceToVRF/Attribute:vrf_name+' => '',
));

