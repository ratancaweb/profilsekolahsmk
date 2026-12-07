<?php
/*
 * Plugin Name: SMK Nusantara – Jenis Konten
 * Description: Mendaftarkan jenis konten Guru & Staf dan Jurusan.
 */

add_action( 'init', function () {
	register_post_type( 'guru', array(
		'labels'       => array(
			'name'          => 'Guru & Staf',
			'singular_name' => 'Guru',
			'add_new_item'  => 'Tambah Guru/Staf',
			'edit_item'     => 'Edit Guru/Staf',
			'search_items'  => 'Cari Guru/Staf',
			'not_found'     => 'Belum ada data guru.',
			'menu_name'     => 'Guru & Staf',
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-businessperson',
		'menu_position'=> 21,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'guru', 'with_front' => false ),
		'show_in_rest' => true,
	) );

	register_post_type( 'jurusan', array(
		'labels'       => array(
			'name'          => 'Jurusan',
			'singular_name' => 'Jurusan',
			'add_new_item'  => 'Tambah Jurusan',
			'edit_item'     => 'Edit Jurusan',
			'search_items'  => 'Cari Jurusan',
			'not_found'     => 'Belum ada jurusan.',
			'menu_name'     => 'Jurusan',
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'menu_position'=> 22,
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'jurusan', 'with_front' => false ),
		'show_in_rest' => true,
	) );
} );
