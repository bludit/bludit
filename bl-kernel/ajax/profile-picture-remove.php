<?php defined('BLUDIT') or die('Bludit CMS.');
header('Content-Type: application/json');

/*
| Delete the profile picture of a user
|
| @_POST['username']	string	Username
|
| @return	array
*/

$username = empty($_POST['username']) ? false : $_POST['username'];

if ($username===false) {
	ajaxResponse(1, 'Error in username.');
}

// Administrators can remove any picture, the other users only their own
if ( ($login->role()!='admin') && ($login->username()!==$username) ) {
	ajaxResponse(1, 'Error in username.');
}

// Check path traversal
if (Text::stringContains($username, DS, false)) {
	$message = 'Path traversal detected.';
	Log::set($message, LOG_TYPE_ERROR);
	ajaxResponse(1, $message);
}

$filename = User::profilePictureFilename($username);
if (Sanitize::pathFile(PATH_UPLOADS_PROFILES.$filename)) {
	if (!Filesystem::rmfile(PATH_UPLOADS_PROFILES.$filename)) {
		ajaxResponse(1, 'Error deleting the profile picture.');
	}
}

ajaxResponse(0, 'Profile picture removed.');

?>
