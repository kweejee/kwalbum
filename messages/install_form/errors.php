<?php defined('SYSPATH') or die('No direct access allowed.');
return
[
	'login_name' =>
	[
		'not_empty' => 'required',
		'default' => 'Invalid Input.',
	],
	'email' =>
	[
		'not_empty' => 'required',
		'email' => 'Invalid email format.',
		'default' => 'Invalid Input.',
	],
	'password' =>
	[
		'not_empty' => 'required',
		'default' => 'Invalid Input.',
	],
	'name' =>
	[
		'not_empty' => 'required',
		'min_length' => 'Your name has to be longer.',
		'max_length' => 'Your name is too long.',
		'default' => 'Invalid Input.',
	],
	'db' => 'There was an error creating the database tables.'
];
