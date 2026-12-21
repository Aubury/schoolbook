<?php

namespace EasyWPSMTP\SetupChecklist;

use EasyWPSMTP\PartnerPlugins\Catalog;

/**
 * Setup Checklist orchestrator.
 *
 * @since 2.16.0
 */
class SetupChecklist {

	/**
	 * Checklist model: sections, items, completion, and progress.
	 *
	 * @since 2.16.0
	 *
	 * @var Checklist
	 */
	private $checklist;

	/**
	 * Per-site state store.
	 *
	 * @since 2.16.0
	 *
	 * @var State
	 */
	private $state;

	/**
	 * Promo sections model (the Pro upsell and the section chrome).
	 *
	 * @since 2.16.0
	 *
	 * @var Promos
	 */
	private $promos;

	/**
	 * The partner plugins the checklist recommends.
	 *
	 * @since 2.16.0
	 *
	 * @var GrowthTools
	 */
	private $growth_tools;

	/**
	 * Admin menu item (sidebar entry + progress bar).
	 *
	 * @since 2.16.0
	 *
	 * @var Menu
	 */
	private $menu;

	/**
	 * Admin page controller (the checklist page route).
	 *
	 * @since 2.16.0
	 *
	 * @var Page
	 */
	private $page;

	/**
	 * AJAX endpoints (the footer dismiss action).
	 *
	 * @since 2.16.0
	 *
	 * @var Ajax
	 */
	private $ajax;

	/**
	 * Initialize the orchestrator.
	 *
	 * @since 2.16.0
	 */
	public function init(): void {

		$this->state = new State();

		// Registered before the is_admin() bail: a test email can also be sent from WP-CLI, where is_admin() is false.
		$this->state->hooks();

		if ( ! is_admin() ) {
			return;
		}

		$this->build_checklist();

		$this->page = new Page( $this->checklist, $this->promos, $this->growth_tools );
		$this->menu = new Menu( $this->checklist, $this->state, $this->page );
		$this->ajax = new Ajax( $this->checklist, $this->state, new Catalog() );

		$this->hooks();
	}

	/**
	 * Get the checklist model, built on first use outside wp-admin.
	 *
	 * @since 2.16.0
	 *
	 * @return Checklist
	 */
	public function get_checklist(): Checklist {

		return $this->checklist ?? $this->build_checklist();
	}

	/**
	 * Get the per-site state store.
	 *
	 * @since 2.16.0
	 *
	 * @return State
	 */
	public function get_state(): State {

		return $this->state;
	}

	/**
	 * Build the checklist model and the promo sources it reads.
	 *
	 * @since 2.16.0
	 *
	 * @return Checklist
	 */
	private function build_checklist(): Checklist {

		$catalog            = new Catalog();
		$this->promos       = new Promos();
		$this->growth_tools = new GrowthTools( $catalog );

		$detector = new CompletionDetector( $this->state );

		$this->checklist = new Checklist(
			new Config( $this->promos, $catalog, $detector ),
			$detector
		);

		return $this->checklist;
	}

	/**
	 * Register the admin-only menu, page, and AJAX hooks.
	 *
	 * @since 2.16.0
	 */
	private function hooks(): void {

		$this->menu->hooks();
		$this->page->hooks();
		$this->ajax->hooks();
	}
}
