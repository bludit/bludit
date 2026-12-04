<?php defined('BLUDIT') or die('Bludit CMS.');

/*
| Verify the signed files Bludit downloads and trusts, core.json of the updates
| and the index of the plugins directory. Bludit never signs anything, the
| secret keys live with the Bludit team.
|
| A signed file is
|
|	{
|		"payload": base64,
|		"signatures": [
|			{"alg": "ed25519", "signature": base64},
|			{"alg": "ecdsa-p256-sha256", "signature": base64}
|		]
|	}
|
| Every file is signed with two algorithms so any host with one of the PHP
| extensions sodium (ed25519) or openssl (ecdsa-p256-sha256) can verify it.
| Without any of them the updates and the plugins directory are not available,
| there is no fallback.
|
| The public keys are in Bludit, one per algorithm, never in the file.
*/

class Signature {

	// TRUE when this server can verify at least one of the algorithms
	public static function available()
	{
		return self::supported('ed25519') || self::supported('ecdsa-p256-sha256');
	}

	private static function supported($alg)
	{
		switch ($alg) {
			case 'ed25519':
				return function_exists('sodium_crypto_sign_verify_detached');
			case 'ecdsa-p256-sha256':
				return function_exists('openssl_verify');
		}
		return false;
	}

	/*
	| Verify a signed file and returns the signed content, FALSE when the file
	| is not valid
	|
	| Every signature this server can verify is verified. The file is valid
	| when at least one is verified and none fails, a failing signature means
	| the file was modified. An algorithm Bludit doesn't know is ignored, a
	| newer file can add one, for example a post-quantum algorithm.
	|
	| @content		string	The signed file
	| @publicKeys	array	alg => public key, base64
	|
	| @return		string|false
	*/
	public static function open($content, $publicKeys)
	{
		if (empty($content) || !is_string($content)) {
			return false;
		}

		$json = json_decode($content, true);
		if (!isset($json['payload'], $json['signatures']) || !is_string($json['payload']) || !is_array($json['signatures'])) {
			return false;
		}

		$payload = base64_decode($json['payload'], true);
		if ($payload === false) {
			return false;
		}

		$verified = 0;
		foreach ($json['signatures'] as $entry) {
			if (!isset($entry['alg'], $entry['signature']) || !is_string($entry['alg']) || !is_string($entry['signature'])) {
				return false;
			}
			if (!isset($publicKeys[$entry['alg']]) || !self::supported($entry['alg'])) {
				continue;
			}

			$signature = base64_decode($entry['signature'], true);
			$publicKey = base64_decode($publicKeys[$entry['alg']], true);
			if (($signature === false) || ($publicKey === false)) {
				return false;
			}

			if (!self::verify($entry['alg'], $signature, $payload, $publicKey)) {
				return false;
			}
			$verified++;
		}

		return ($verified > 0) ? $payload : false;
	}

	/*
	| @alg			string	ed25519 or ecdsa-p256-sha256
	| @signature	string	Raw bytes, 64 bytes for ed25519, DER for ecdsa
	| @message		string
	| @publicKey	string	Raw bytes, 32 bytes for ed25519, DER for ecdsa
	|
	| @return		boolean
	*/
	private static function verify($alg, $signature, $message, $publicKey)
	{
		try {
			if ($alg === 'ed25519') {
				if ((strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) || (strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES)) {
					return false;
				}
				return sodium_crypto_sign_verify_detached($signature, $message, $publicKey);
			}

			if ($alg === 'ecdsa-p256-sha256') {
				$pem = "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode($publicKey), 64, "\n") . "-----END PUBLIC KEY-----\n";
				// 1 valid, 0 not valid, -1 or FALSE on error
				return openssl_verify($message, $signature, $pem, OPENSSL_ALGO_SHA256) === 1;
			}
		} catch (Throwable $e) {
			return false;
		}

		return false;
	}
}
