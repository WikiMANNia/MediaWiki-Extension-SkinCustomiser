# SkinCustomiser
Die Pflege der MediaWiki-Erweiterung [SkinCustomiser](https://wikimannia.org/mediawiki.org/Extension-SkinCustomiser/de.html) wird von WikiMANNia verwaltet.

The maintenance of the MediaWiki extension [SkinCustomiser](https://wikimannia.org/mediawiki.org/Extension-SkinCustomiser.html) is managed by WikiMANNia.

El mantenimiento de la extensión de MediaWiki [SkinCustomiser](https://wikimannia.org/mediawiki.org/Extension-SkinCustomiser/es.html) está gestionado por WikiMANNia.

## Description

Customises existing MediaWiki skins. Add scripts and meta data in the header area. Add translated labels to the sidebar.

Installation instructions can be found at [MediaWiki](http://www.mediawiki.org/wiki/Extension:SkinCustomiser).

## Configuration

### Add head data

* $wgSkinCustomiserHeadItems = [
		[ "key1", "content1" ],
		[ "key2", "content2" ]
	];

### Add meta data

* $wgSkinCustomiserMetaItems = [
		[ "name1", "content1" ]
		[ "name2", "content2" ],
	];

### Add bottom data

* $wgSkinCustomiserDisplayBottom = "&lt;p>Something at the bottom of every page.&lt;/p>";

### Add scripts

* $wgSkinCustomiserScripts = '&lt;script type="text/javascript">Some script code here!&lt;/script>';

### Configure logo

$wgLogos   = [ '1x' => "$wgScriptPath/extensions/SkinCustomiser/resources/images/logo.png" ];

$wgFavicon = "$wgScriptPath/extensions/SkinCustomiser/resources/images/favicon.ico";

#### Skin `vector-2022`

$wgLogos = [

'1x' => "$wgScriptPath/extensions/SkinCustomiser/resources/images/logo.png",

'icon' => "$wgScriptPath/extensions/SkinCustomiser/resources/images/logo-icon.svg",

'wordmark' => [

"src" => "$wgScriptPath/extensions/SkinCustomiser/resources/images/logo-wordmark.svg",

"width" => 160, "height" => 24 ],

'tagline' => [

"src" => "$wgScriptPath/extensions/SkinCustomiser/resources/images/logo-tagline.svg",

"width" => 160, "height" => 14 ]

];

$wgFavicon = "$wgScriptPath/extensions/SkinCustomiser/resources/images/favicon.ico";

## Version history

1.0.0

* First public release

1.1.0

* Add Support for MediaWiki:Mobile.css

1.2.0

* Add Support for `fallback`, `minerva`, `timeless`, `vector-2022`

2.0.0

* Refactoring
* Adding features from extension [PCR GUI Inserts](https://www.mediawiki.org/wiki/Extension:PCR_GUI_Inserts)

2.0.1

* Support added for Skin [Monaco](https://www.mediawiki.org/wiki/Skin:Monaco).

2.0.2

* Support added for Skin [Citizen](https://www.mediawiki.org/wiki/Skin:Citizen).

2.0.3

* Add Support for REL1_44

2.1.0

* Refactoring classes, namespace and backward compatibility.

3.0.0

* Version 2.x worked well but had a conflict with the ´[Theme](https://wikimannia.org/mediawiki.org/Extension-Theme_(Fork).html)´ extension.
* CSS resources are now assigned to the `customtheme` theme.
* Sets `customtheme` as the default theme if ´$wgDefaultThemes´ is not configured.

3.1.0

* Add "themeloader.skins.common"
