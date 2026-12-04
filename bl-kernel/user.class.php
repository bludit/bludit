<?php defined('BLUDIT') or die('Bludit CMS.');

class User
{
	protected $vars;

	function __construct($username)
	{
		global $users;

		$this->vars['username'] = $username;

		if ($username === false) {
			$row = $users->getDefaultFields();
		} else {
			if (Text::isEmpty($username) || !$users->exists($username)) {
				$errorMessage = 'User not found in the database by username [' . $username . ']';
				Log::set(__METHOD__ . LOG_SEP . $errorMessage);
				throw new Exception($errorMessage);
			}
			$row = $users->getUserDB($username);
		}

		foreach ($row as $field => $value) {
			$this->setField($field, $value);
		}
	}

	public function getValue($field)
	{
		if (isset($this->vars[$field])) {
			return $this->vars[$field];
		}
		return false;
	}

	public function setField($field, $value)
	{
		$this->vars[$field] = $value;
		return true;
	}

	public function getDB()
	{
		return $this->vars;
	}

	public function username()
	{
		return $this->getValue('username');
	}

	public function description()
	{
		return $this->getValue('description');
	}

	public function nickname()
	{
		return $this->getValue('nickname');
	}

	public function firstName()
	{
		return $this->getValue('firstName');
	}

	public function lastName()
	{
		return $this->getValue('lastName');
	}

	public function tokenAuth()
	{
		return $this->getValue('tokenAuth');
	}

	public function role()
	{
		return $this->getValue('role');
	}

	public function password()
	{
		return $this->getValue('password');
	}

	public function enabled()
	{
		$password = $this->getValue('password');
		return $password != '!';
	}

	public function salt()
	{
		return $this->getValue('salt');
	}

	public function email()
	{
		return $this->getValue('email');
	}

	public function registered()
	{
		return $this->getValue('registered');
	}

	public function website()
	{
		return $this->getValue('website');
	}

	// X, the field keeps the old name "twitter" for compatibility with themes
	public function twitter()
	{
		return $this->getValue('twitter');
	}

	public function x()
	{
		return $this->twitter();
	}

	public function facebook()
	{
		return $this->getValue('facebook');
	}

	public function codepen()
	{
		return $this->getValue('codepen');
	}

	public function instagram()
	{
		return $this->getValue('instagram');
	}

	public function github()
	{
		return $this->getValue('github');
	}

	public function gitlab()
	{
		return $this->getValue('gitlab');
	}

	public function linkedin()
	{
		return $this->getValue('linkedin');
	}

	public function xing()
	{
		return $this->getValue('xing');
	}

	public function telegram()
	{
		return $this->getValue('telegram');
	}

	public function mastodon()
	{
		return $this->getValue('mastodon');
	}

	public function vk()
	{
		return $this->getValue('vk');
	}

	public function youtube()
	{
		return $this->getValue('youtube');
	}

	public function bluesky()
	{
		return $this->getValue('bluesky');
	}

	public function threads()
	{
		return $this->getValue('threads');
	}

	public function tiktok()
	{
		return $this->getValue('tiktok');
	}

	public function reddit()
	{
		return $this->getValue('reddit');
	}

	public function pinterest()
	{
		return $this->getValue('pinterest');
	}

	public function twitch()
	{
		return $this->getValue('twitch');
	}

	// Returns the filename of the profile picture for a username, the file may not exist
	// Used by the upload, the removal and the views, so all of them point to the same file
	public static function profilePictureFilename($username)
	{
		// Sanitize username for filename to prevent issues with special characters
		$sanitizedUsername = Text::removeSpecialCharacters($username, '-');
		$sanitizedUsername = Text::removeQuotes($sanitizedUsername);
		$sanitizedUsername = Text::removeSpaces($sanitizedUsername, '-');
		return $sanitizedUsername . '.png';
	}

	// Returns the URL of the profile picture, FALSE if the user doesn't have one
	public function profilePicture()
	{
		$filename = self::profilePictureFilename($this->getValue('username'));
		if (!file_exists(PATH_UPLOADS_PROFILES . $filename)) {
			return false;
		}
		return DOMAIN_UPLOADS_PROFILES . $filename;
	}

	public function json($returnsArray = false)
	{
		$tmp['username'] 	= $this->username();
		$tmp['firstName'] 	= $this->firstName();
		$tmp['lastName'] 	= $this->lastName();
		$tmp['nickname'] 	= $this->nickname();
		$tmp['description'] 	= $this->description();
		$tmp['website'] 	= $this->website();
		$tmp['twitter'] 	= $this->twitter();
		$tmp['facebook'] 	= $this->facebook();
		$tmp['codepen'] 	= $this->codepen();
		$tmp['instagram'] 	= $this->instagram();
		$tmp['github'] 		= $this->github();
		$tmp['gitlab'] 		= $this->gitlab();
		$tmp['linkedin'] 	= $this->linkedin();
		$tmp['xing'] 		= $this->xing();
		$tmp['telegram'] 		= $this->telegram();
		$tmp['mastodon']	= $this->mastodon();
		$tmp['vk']		= $this->vk();
		$tmp['youtube'] 	= $this->youtube();
		$tmp['bluesky'] 	= $this->bluesky();
		$tmp['threads'] 	= $this->threads();
		$tmp['tiktok'] 		= $this->tiktok();
		$tmp['reddit'] 		= $this->reddit();
		$tmp['pinterest'] 	= $this->pinterest();
		$tmp['twitch'] 		= $this->twitch();
		$tmp['profilePicture']	= $this->profilePicture();

		if ($returnsArray) {
			return $tmp;
		}

		return json_encode($tmp);
	}
}
