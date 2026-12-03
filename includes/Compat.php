<?php

namespace MediaWiki\Extension\SkinCustomiser;

class Compat {

	/** @var UserOptionsLookup */
	private $userOptionsLookup;

	/**
	 * @param SkinFactory $skinFactory
	 * @param UserOptionsLookup $userOptionsLookup
	 */
	public function __construct(
		$skinFactory,
		$userOptionsLookup
	) {
		$this->skinFactory = $skinFactory;
		$this->userOptionsLookup = $userOptionsLookup;
	}

    public static function init(): void {
        self::aliasCoreClasses();
    }

    private static function aliasCoreClasses(): void {

		// Class aliases for multi-version compatibility.
		// These need to be in global scope so phan can pick up on them,
		// and before any use statements that make use of the namespaced names.
		if ( class_exists( \ResourceLoader::class ) && /* < 1.39 */
			!class_exists( 'MediaWiki\\ResourceLoader\\ResourceLoader', false ) ) {
			class_alias(
				\ResourceLoader::class,
				'MediaWiki\\ResourceLoader\\ResourceLoader'
			);
		}
		if ( class_exists( \OutputPage::class ) && /* < 1.41 */
			!class_exists( 'MediaWiki\\Output\\OutputPage', false ) ) {
			class_alias(
				\OutputPage::class,
				'MediaWiki\\Output\\OutputPage'
			);
		}
		if ( class_exists( \User::class ) && /* < 1.41 */
			!class_exists( 'MediaWiki\\User\\User', false ) ) {
			class_alias(
				\User::class,
				'MediaWiki\\User\\User'
			);
		}
		if ( class_exists( \RequestContext::class ) && /* < 1.42 */
			!class_exists( 'MediaWiki\\Context\\RequestContext', false ) ) {
			class_alias(
				\RequestContext::class,
				'MediaWiki\\Context\\RequestContext'
			);
		}
		if ( class_exists( \ExtensionRegistry::class ) && /* < 1.43 */
			!class_exists( 'MediaWiki\\Registration\\ExtensionRegistry', false ) ) {
			class_alias(
				\ExtensionRegistry::class,
				'MediaWiki\\Registration\\ExtensionRegistry'
			);
		}
		if ( class_exists( \Skin::class ) && /* < 1.44 */
			!class_exists( 'MediaWiki\\Skin\\Skin', false ) ) {
			class_alias(
				\Skin::class,
				'MediaWiki\\Skin\\Skin'
			);
		}
		if ( class_exists( \SpecialVersion::class ) && /* < 1.46, @deprecated since 1.41 */
			!class_exists( 'MediaWiki\\Specials\\SpecialVersion', false ) ) {
			class_alias(
				\SpecialVersion::class,
				'MediaWiki\\Specials\\SpecialVersion'
			);
		}
		if ( class_exists( \MediaWiki\User\UserOptionsLookup::class ) && // < 1.46
			!class_exists( 'MediaWiki\\User\\Options\\UserOptionsLookup', false ) ) {
			class_alias(
				\MediaWiki\User\UserOptionsLookup::class,
				'MediaWiki\\User\\Options\\UserOptionsLookup'
			);
		}
    }
}