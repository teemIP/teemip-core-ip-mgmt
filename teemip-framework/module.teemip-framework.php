<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

SetupWebPage::AddModule(
	__FILE__, // Path to the current file, all other file names are relative to the directory containing this file
	'teemip-framework/3.3.1',
	array(
		// Identification
		//
		'label' => 'TeemIp Framework',
		'category' => 'business',

		// Setup
		//
		'dependencies' => array(
			'itop-config-mgmt/3.2.0',
		),
		'mandatory' => true,
		'visible' => false,
		'installer' => 'TeemIpFrameworkInstaller',

		// Components
		//
		'datamodel' => array(
			'vendor/autoload.php',
			'src/Model/AttributeAliasList.php',
			'src/Model/AttributeClassWithIP.php',
			'src/Model/AttributeDomainName.php',
			'src/Model/AttributeHostName.php',
			'src/Model/AttributeIPFieldInClass.php',
			'src/Model/AttributeIPPercentage.php',
			'src/Model/AttributeMacAddress.php',
			'src/Model/DashletBadgeFiltered.php',
            'src/Model/TeemIpObjectResult.php',
			'model.teemip-framework.php',
		),
		'webservice' => array(),
		'data.struct' => array(// add your 'structure' definition XML files here,
		),
		'data.sample' => array(// add your sample data XML files here,
			'data/data.sample.IPGlue.xml',
			'data/data.sample.IPConfig.xml',
			'data/data.sample.IPRangeUsage.xml',
			'data/data.sample.IPUsage.xml',
		),

		// Documentation
		//
		'doc.manual_setup' => '', // hyperlink to manual setup documentation, if any
		'doc.more_information' => '', // hyperlink to more information, if any 

		// Default settings
		//
		'settings' => array(// Module specific settings go here, if any
		),
	)
);

if (!class_exists('TeemIpFrameworkInstaller')) {
	// Module installation handler
	//
	class TeemIpFrameworkInstaller extends ModuleInstallerAPI
	{
		/**
		 * Handler called after the creation/update of the database schema
		 *
		 * @param $oConfiguration Config The new configuration of the application
		 * @param $sPreviousVersion string Previous version number of the module (empty string in case of first install)
		 * @param $sCurrentVersion string Current version number of the module
		 */
		public static function AfterDatabaseCreation(Config $oConfiguration, $sPreviousVersion, $sCurrentVersion)
		{
			// Load contact roles used on links between contacts and CIs (Owner, Technical contact)
			// Names are in English only, as the contact types delivered by iTop.
			// Existing roles are reconciled on their name, so they are not duplicated.
			if (version_compare($sPreviousVersion, $sCurrentVersion, '!=')) {
				$sFileName = dirname(__FILE__).'/data/data.struct.ContactType.xml';
				SetupLog::Info("Module teemip-framework: loading contact roles from $sFileName");

				CMDBObject::SetTrackInfo('Initialization');
				$oMyChange = CMDBObject::GetCurrentChange();
				$oDataLoader = new XMLDataLoader();
				$oDataLoader->StartSession($oMyChange);
				$oDataLoader->LoadFile($sFileName, false, true);
				$oDataLoader->EndSession();
			}
		}
	}
}
