<?php
/** SCF field definitions. Schema in Git, editorial values in WordPress. */
defined( 'ABSPATH' ) || exit;

/** Stable keys must survive label and layout changes. */
function bt_theme_field( $scope, $name, $label, $type = 'text', $settings = array() ) {
	return array_merge(
		array( 'key' => 'field_bt_' . $scope . '_' . $name, 'name' => $name, 'label' => $label, 'type' => $type ),
		$settings
	);
}

function bt_theme_register_fields() {
	// Compatibility guard, not an installation check or an admin dependency probe.
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$image = array( 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'mime_types' => 'jpg,jpeg,png,webp,avif', 'instructions' => 'Usare la Libreria media e compilare il testo alternativo quando l’immagine è informativa.' );
	$rich_text = array( 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'delay' => 0 );
	$link = array( 'return_format' => 'array', 'instructions' => 'Selezionare la destinazione e inserire il testo approvato del collegamento.' );
	$layouts = array();
	$layout = static function ( $name, $label, $fields, $max = '' ) {
		return array( 'key' => 'layout_bt_' . $name, 'name' => $name, 'label' => $label, 'display' => 'block', 'sub_fields' => $fields, 'min' => '', 'max' => $max );
	};

	$layouts['layout_bt_hero'] = $layout( 'hero', 'Hero — immagine e titolo principale', array(
		bt_theme_field( 'hero', 'title', 'Titolo H1', 'text', array( 'required' => 1 ) ),
		bt_theme_field( 'hero', 'highlight', 'Parola da evidenziare in oro', 'text', array( 'instructions' => 'Inserire una parola già presente nel titolo, senza HTML.' ) ),
		bt_theme_field( 'hero', 'image', 'Immagine', 'image', $image ),
		bt_theme_field( 'hero', 'image_position', 'Posizione del soggetto', 'select', array( 'choices' => array( 'left' => 'Sinistra', 'center' => 'Centro', 'right' => 'Destra' ), 'default_value' => 'center', 'return_format' => 'value' ) ),
	), 1 );

	$layouts['layout_bt_statement'] = $layout( 'statement', 'Fascia introduttiva — blu e bianco', array(
		bt_theme_field( 'statement', 'text', 'Claim H2', 'textarea', array( 'rows' => 4, 'new_lines' => '', 'required' => 1, 'instructions' => 'Testo approvato dalla cliente. Lo stile blu con testo bianco è gestito dal tema.' ) ),
	) );

	$layouts['layout_bt_media_text'] = $layout( 'media_text', 'Testo con immagine o video', array(
		bt_theme_field( 'media_text', 'title', 'Titolo H2', 'text', array( 'required' => 1 ) ),
		bt_theme_field( 'media_text', 'body', 'Testo', 'wysiwyg', $rich_text ),
		bt_theme_field( 'media_text', 'signature', 'Firma facoltativa' ),
		bt_theme_field( 'media_text', 'anchor', 'Collegamento interno', 'select', array( 'choices' => array( '' => 'Nessuno', 'our-story' => 'Presentazione agenzia (menu About us)' ), 'allow_null' => 1, 'return_format' => 'value' ) ),
		bt_theme_field( 'media_text', 'media_side', 'Posizione immagine su desktop', 'select', array( 'choices' => array( 'left' => 'Sinistra', 'right' => 'Destra' ), 'default_value' => 'left', 'return_format' => 'value', 'instructions' => 'Su mobile il tema mantiene un ordine di lettura coerente.' ) ),
		bt_theme_field( 'media_text', 'media_type', 'Tipo di contenuto', 'radio', array( 'choices' => array( 'image' => 'Immagine', 'video' => 'Video' ), 'default_value' => 'image', 'layout' => 'horizontal', 'return_format' => 'value' ) ),
		bt_theme_field( 'media_text', 'image', 'Immagine / copertina video', 'image', $image ),
		bt_theme_field( 'media_text', 'video_url', 'URL video', 'url', array( 'conditional_logic' => array( array( array( 'field' => 'field_bt_media_text_media_type', 'operator' => '==', 'value' => 'video' ) ) ) ) ),
	) );

	$layouts['layout_bt_offers'] = $layout( 'offers', 'Offerte — griglia delle card', array(
		bt_theme_field( 'offers', 'intro', 'Frase introduttiva', 'textarea', array( 'rows' => 2, 'new_lines' => '' ) ),
		bt_theme_field( 'offers', 'title', 'Titolo H2', 'text', array( 'required' => 1 ) ),
		bt_theme_field( 'offers', 'items', 'Offerte', 'repeater', array(
			'layout' => 'block', 'button_label' => 'Aggiungi offerta', 'min' => 1, 'max' => 6, 'collapsed' => 'field_bt_offer_title',
			'instructions' => 'Le sei categorie approvate della homepage. Non sono le esperienze del planner.',
			'sub_fields' => array(
				bt_theme_field( 'offer', 'title', 'Titolo card', 'text', array( 'required' => 1 ) ),
				bt_theme_field( 'offer', 'description', 'Descrizione', 'textarea', array( 'rows' => 3, 'new_lines' => '' ) ),
				bt_theme_field( 'offer', 'image', 'Immagine', 'image', $image ),
				bt_theme_field( 'offer', 'link', 'Destinazione e testo CTA', 'link', array_merge( $link, array( 'required' => 1 ) ) ),
			),
		) ),
	), 1 );

	$layouts['layout_bt_benefits'] = $layout( 'benefits', 'Vantaggi — icone e testi', array(
		bt_theme_field( 'benefits', 'title', 'Titolo H2', 'text', array( 'required' => 1 ) ),
		bt_theme_field( 'benefits', 'items', 'Vantaggi', 'repeater', array(
			'layout' => 'block', 'button_label' => 'Aggiungi vantaggio', 'min' => 1, 'max' => 12, 'collapsed' => 'field_bt_benefit_title',
			'sub_fields' => array(
				bt_theme_field( 'benefit', 'title', 'Titolo', 'text', array( 'required' => 1 ) ),
				bt_theme_field( 'benefit', 'description', 'Descrizione', 'textarea', array( 'rows' => 4, 'new_lines' => '' ) ),
				bt_theme_field( 'benefit', 'icon', 'Icona', 'image', $image ),
			),
		) ),
	) );

	$layouts['layout_bt_reviews'] = $layout( 'reviews', 'Recensioni — video e Tripadvisor', array(
		bt_theme_field( 'reviews', 'title', 'Titolo H2', 'text', array( 'required' => 1 ) ),
		bt_theme_field( 'reviews', 'intro', 'Sottotitolo', 'textarea', array( 'rows' => 2, 'new_lines' => '' ) ),
		bt_theme_field( 'reviews', 'image', 'Copertina video', 'image', $image ),
		bt_theme_field( 'reviews', 'video_url', 'URL video', 'url' ),
		bt_theme_field( 'reviews', 'tripadvisor_url', 'Pagina ufficiale Tripadvisor', 'url', array( 'instructions' => 'Il widget ufficiale resta da integrare. Non inserire script, punteggi o recensioni manuali.' ) ),
	), 1 );

	$layouts['layout_bt_closing'] = $layout( 'closing', 'Chiusura — titolo, collegamenti e claim', array(
		bt_theme_field( 'closing', 'title', 'Titolo H2', 'text', array( 'required' => 1 ) ),
		bt_theme_field( 'closing', 'use_offer_links', 'Riprendi i collegamenti delle offerte', 'true_false', array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Usare le destinazioni della sezione Offerte per evitare duplicazioni. Se disattivo, non mostrare pulsanti.' ) ),
		bt_theme_field( 'closing', 'text', 'Claim conclusivo', 'textarea', array( 'rows' => 3, 'new_lines' => '' ) ),
	), 1 );

	acf_add_local_field_group( array(
		'key' => 'group_bt_home_sections',
		'title' => 'Homepage — sezioni',
		'fields' => array(
			bt_theme_field( 'home', 'sections', 'Sezioni della homepage', 'flexible_content', array(
				'name' => 'bt_page_sections',
				'layouts' => $layouts,
				'button_label' => 'Aggiungi sezione',
				'max' => 20,
				'instructions' => 'Definizioni gestite nel tema. Inserire i testi approvati e riordinare trascinando le sezioni. Le modifiche salvate aggiornano la homepage. Il testo vuoto non viene sostituito automaticamente con quello del prototipo.',
			) ),
		),
		'location' => array( array( array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ) ) ),
		'position' => 'normal',
		'style' => 'default',
		'active' => true,
		'show_in_rest' => 0,
	) );
}
add_action( 'acf/init', 'bt_theme_register_fields' );
