<?php
/**
 * Hooks for SkinCustomiser extension
 *
 * @author WikiMANNia
 *
 * @license GPL-2.0-or-later
 *
 * @file
 * @ingroup Extensions
 */

namespace MediaWiki\Extension\SkinCustomiser;

use MediaWiki\Hook\BeforePageDisplayHook;
use MediaWiki\Hook\SkinAfterBottomScriptsHook;

if ( class_exists( \GlobalVarConfig::class ) && /* < 1.41 */
	!class_exists( 'MediaWiki\\Config\\GlobalVarConfig', false ) ) {
	class_alias(
		\GlobalVarConfig::class,
		'MediaWiki\\Config\\GlobalVarConfig'
	);
}

use MediaWiki\Config\GlobalVarConfig;
use MediaWiki\Context\RequestContext;
use MediaWiki\MediaWikiServices;
use MediaWiki\Output\OutputPage;
use MediaWiki\ResourceLoader\ResourceLoader;
use MediaWiki\Registration\ExtensionRegistry;
use MediaWiki\Skin\Skin;
use MediaWiki\Specials\SpecialVersion;
use MediaWiki\User\Options\UserOptionsLookup;
use MediaWiki\User\User;

/**
 * PHPMD will warn us about these things here but since they're hooks,
 * we really don't have much choice.
 *
 * @SuppressWarnings(PHPMD.CamelCaseMethodName)
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 *
 * @phpcs:disable MediaWiki.NamingConventions.LowerCamelFunctionsName.FunctionName
 */
class Hooks implements
	BeforePageDisplayHook,
	SkinAfterBottomScriptsHook
{
	private GlobalVarConfig $config;
	private UserOptionsLookup $userOptionsLookup;

	/**
	 * @param GlobalVarConfig $config
	 */
	public function __construct(
		GlobalVarConfig $config,
		UserOptionsLookup $userOptionsLookup
	) {
		$this->config = $config;
		$this->userOptionsLookup = $userOptionsLookup;
	}

    public static function onRegistration() {
        Compat::init();
    }

	/**
	 * https://www.mediawiki.org/wiki/Manual:Hooks/BeforePageDisplay
	 *
	 * @param OutputPage $out
	 * @param Skin $skin
	 * @return void This hook must not abort, it must return no value
	 */
	public function onBeforePageDisplay( $out, $skin ): void {

		$_array = $this->config->get( "SkinCustomiserHeadItems" );
		if ( is_array( $_array ) ) {

			foreach ( $_array as $value ) {
				$out->addHeadItem( $value[0], $value[1] );
			}
		}

		$_array = $this->config->get( "SkinCustomiserMetaItems" );
		if ( is_array( $_array ) ) {

			foreach ( $_array as $value ) {
				$out->addMeta( $value[0], $value[1] );
			}
		}

		$_string = $this->config->get( "SkinCustomiserDisplayBottom" );
		if ( !empty( $_string ) ) {
			$out->addHTML( $_string );
		}


		$skinName = $skin->getSkinName();
		$customThemeName = self::getSkinFallbackTheme();
		// theme 'customtheme' is assumed, if $wgDefaultThemes is not set
		$defaultTheme = self::getDefaultTheme( $skinName, $customThemeName );

		// Check the following things in this order:
		// 1) per-page usetheme URL parameter
		// 2) user's personal preference/override
		// 3) value of $wgDefaultTheme (set in site configuration)
		$themeName = $out->getRequest()->getRawVal( 'usetheme' )
			?? $this->userOptionsLookup->getOption( $out->getUser(), 'theme' )
			?? $defaultTheme;

#echo "===> Skincustomiser - Skin: $skinName - Theme: $themeName <=== ";
		if ( !self::isSupportedSkin( $skinName ) ) {
			// skin is not supported!
			return;
		}
		if ( !self::isSupportedTheme( $themeName ) ) {
			// only theme 'customtheme' is to be loaded!
			return;
		}

		if ( ExtensionRegistry::getInstance()->isLoaded( 'Theme' ) ) {
			// if extension 'Theme' is installed, extension 'Theme' will do the job
#echo "===> Theme: installed! <=== ";
			return;
		}
#echo "===> Theme: not installed! <=== ";

		$moduleName = "themeloader.skins.$skinName.$customThemeName";
		$script = $out->getResourceLoader()->getLoadScript( 'local' );
		$title = $out->getTitle();

		if (
			$title->isSpecial( 'Preferences' ) ||
			$title->isSpecial( 'GlobalPreferences' )
		) {
			// Add the CSS file with a <link> element.
			// This allows to remove the theme style on live preview.
			$out->addLink( [
				'id' => 'mw-themeloader-module',
				'data-theme' => $themeName,
				'rel' => 'stylesheet',
				'href' => wfAppendQuery( $script, [
					'modules' => $moduleName,
					'only' => 'styles',
					'skin' => $skinName
				] )
			] );
		} else {
			// Add the CSS file via ResourceLoader.
			$out->addModuleStyles( $moduleName );
		}
	}

	/**
	 * https://www.mediawiki.org/wiki/Manual:Hooks/SkinAfterBottomScripts
	 *
	 * @param Skin $skin
	 * @param string &$text BottomScripts text. Append to $text to add additional text/scripts after
	 *   the stock bottom scripts.
	 * @return bool|void True or no return value to continue or false to abort
	 */
	public function onSkinAfterBottomScripts( $skin, &$text ) {

		$_string = $this->config->get( "SkinCustomiserScripts" );
		if ( !empty( $_string ) ) {
			$text .= $_string;
		}
	}

	/**
	 * Gets the default theme.
	 */
	private static function getDefaultTheme( $ourSkin, $hardcodedFallback ) {

		$config = MediaWikiServices::getInstance()->getMainConfig();

		// old style for backward compatibility
		$defaultTheme = $config->has( 'DefaultTheme' )
				? $config->get( 'DefaultTheme' )
				: $hardcodedFallback;
		// new style: Per-Skin Default Theme
		$defaultThemes = $config->has( 'DefaultThemes' )
				? $config->get( 'DefaultThemes' )
				: [];

		if ( is_array( $defaultThemes ) &&
			isset( $defaultThemes[$ourSkin] ) &&
			is_string( $defaultThemes[$ourSkin] ) ) {
			$defaultTheme = $defaultThemes[$ourSkin];
		}
		elseif ( is_string( $defaultThemes ) ) {
			$defaultTheme = $defaultThemes;
		}

		return $defaultTheme;
	}

	private static function isSupportedSkin( string $skinName ): bool {

		return in_array( $skinName, [ 'citizen', 'cologneblue', 'minerva', 'modern', 'monaco', 'monobook', 'timeless', 'vector', 'vector-2022' ] );
	}

	private static function isSupportedTheme( string $themeName ): bool {

		return in_array( $themeName, [ 'jewiki', self::getSkinFallbackTheme() ] );
	}

	/**
	 * Fallback, if ´$wgDefaultTheme´ is not valid
	 */
	private static function getSkinFallbackTheme(): string {
		return 'customtheme';
	}
}
