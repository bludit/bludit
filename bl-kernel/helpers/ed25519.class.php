<?php defined('BLUDIT') or die('Bludit CMS.');

/*
| Ed25519 signature verification in plain PHP, port of the verification half of
| TweetNaCl (public domain). Only needs the hash extension (always enabled
| since PHP 7.4) and 64-bit integers, so the signed downloads work on every
| host, with or without the sodium extension. Verification uses no secret, so
| it does not need to be constant time.
|
| Bludit never signs anything, the secret keys live with the Bludit team. Used
| for the files Bludit downloads and trusts, core.json of the updates and the
| index of the plugins directory, each one with its own public key.
*/

class Ed25519
{
	private static $D  = array(0x78a3, 0x1359, 0x4dca, 0x75eb, 0xd8ab, 0x4141, 0x0a4d, 0x0070, 0xe898, 0x7779, 0x4079, 0x8cc7, 0xfe73, 0x2b6f, 0x6cee, 0x5203);
	private static $D2 = array(0xf159, 0x26b2, 0x9b94, 0xebd6, 0xb156, 0x8283, 0x149a, 0x00e0, 0xd130, 0xeef3, 0x80f2, 0x198e, 0xfce7, 0x56df, 0xd9dc, 0x2406);
	private static $X  = array(0xd51a, 0x8f25, 0x2d60, 0xc956, 0xa7b2, 0x9525, 0xc760, 0x692c, 0xdc5c, 0xfdd6, 0xe231, 0xc0a4, 0x53fe, 0xcd6e, 0x36d3, 0x2169);
	private static $Y  = array(0x6658, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666, 0x6666);
	private static $I  = array(0xa0b0, 0x4a0e, 0x1b27, 0xc4ee, 0xe478, 0xad2f, 0x1806, 0x2f43, 0xd7a7, 0x3dfb, 0x0099, 0x2b4d, 0xdf0b, 0x4fc1, 0x2480, 0x2b83);
	private static $L  = array(0xed, 0xd3, 0xf5, 0x5c, 0x1a, 0x63, 0x12, 0x58, 0xd6, 0x9c, 0xf7, 0xa2, 0xde, 0xf9, 0xde, 0x14, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0x10);

	private static function gf($init = 0)
	{
		$r = array_fill(0, 16, 0);
		$r[0] = $init;
		return $r;
	}

	private static function car(&$o)
	{
		for ($i = 0; $i < 16; $i++) {
			$o[$i] += 65536;
			$c = $o[$i] >> 16;
			if ($i < 15) {
				$o[$i + 1] += $c - 1;
			} else {
				$o[0] += 38 * ($c - 1);
			}
			$o[$i] -= $c << 16;
		}
	}

	private static function sel(&$p, &$q, $b)
	{
		$c = ~($b - 1);
		for ($i = 0; $i < 16; $i++) {
			$t = $c & ($p[$i] ^ $q[$i]);
			$p[$i] ^= $t;
			$q[$i] ^= $t;
		}
	}

	private static function pack25519($n)
	{
		$t = $n;
		self::car($t);
		self::car($t);
		self::car($t);
		$m = self::gf();
		for ($j = 0; $j < 2; $j++) {
			$m[0] = $t[0] - 0xffed;
			for ($i = 1; $i < 15; $i++) {
				$m[$i] = $t[$i] - 0xffff - (($m[$i - 1] >> 16) & 1);
				$m[$i - 1] &= 0xffff;
			}
			$m[15] = $t[15] - 0x7fff - (($m[14] >> 16) & 1);
			$b = ($m[15] >> 16) & 1;
			$m[14] &= 0xffff;
			self::sel($t, $m, 1 - $b);
		}
		$o = array();
		for ($i = 0; $i < 16; $i++) {
			$o[2 * $i] = $t[$i] & 0xff;
			$o[2 * $i + 1] = ($t[$i] >> 8) & 0xff;
		}
		return $o;
	}

	private static function neq($a, $b)
	{
		return self::pack25519($a) !== self::pack25519($b);
	}

	private static function par($a)
	{
		$d = self::pack25519($a);
		return $d[0] & 1;
	}

	private static function unpack25519($n)
	{
		$o = array();
		for ($i = 0; $i < 16; $i++) {
			$o[$i] = $n[2 * $i] + ($n[2 * $i + 1] << 8);
		}
		$o[15] &= 0x7fff;
		return $o;
	}

	private static function A($a, $b)
	{
		$o = array();
		for ($i = 0; $i < 16; $i++) {
			$o[$i] = $a[$i] + $b[$i];
		}
		return $o;
	}

	private static function Z($a, $b)
	{
		$o = array();
		for ($i = 0; $i < 16; $i++) {
			$o[$i] = $a[$i] - $b[$i];
		}
		return $o;
	}

	private static function M($a, $b)
	{
		$t = array_fill(0, 31, 0);
		for ($i = 0; $i < 16; $i++) {
			$ai = $a[$i];
			for ($j = 0; $j < 16; $j++) {
				$t[$i + $j] += $ai * $b[$j];
			}
		}
		for ($i = 0; $i < 15; $i++) {
			$t[$i] += 38 * $t[$i + 16];
		}
		$o = array_slice($t, 0, 16);
		self::car($o);
		self::car($o);
		return $o;
	}

	private static function S($a)
	{
		return self::M($a, $a);
	}

	private static function inv($i)
	{
		$c = $i;
		for ($a = 253; $a >= 0; $a--) {
			$c = self::S($c);
			if ($a != 2 && $a != 4) {
				$c = self::M($c, $i);
			}
		}
		return $c;
	}

	private static function pow2523($i)
	{
		$c = $i;
		for ($a = 250; $a >= 0; $a--) {
			$c = self::S($c);
			if ($a != 1) {
				$c = self::M($c, $i);
			}
		}
		return $c;
	}

	// p = p + q, points in extended coordinates
	private static function add(&$p, $q)
	{
		$a = self::M(self::Z($p[1], $p[0]), self::Z($q[1], $q[0]));
		$b = self::M(self::A($p[0], $p[1]), self::A($q[0], $q[1]));
		$c = self::M(self::M($p[3], $q[3]), self::$D2);
		$d = self::M($p[2], $q[2]);
		$d = self::A($d, $d);
		$e = self::Z($b, $a);
		$f = self::Z($d, $c);
		$g = self::A($d, $c);
		$h = self::A($b, $a);
		$p = array(self::M($e, $f), self::M($h, $g), self::M($g, $f), self::M($e, $h));
	}

	private static function pack($p)
	{
		$zi = self::inv($p[2]);
		$tx = self::M($p[0], $zi);
		$ty = self::M($p[1], $zi);
		$r = self::pack25519($ty);
		$r[31] ^= self::par($tx) << 7;
		return $r;
	}

	// s * q, s is 32 bytes little endian
	private static function scalarmult($q, $s)
	{
		$p = array(self::gf(0), self::gf(1), self::gf(1), self::gf(0));
		for ($i = 255; $i >= 0; $i--) {
			$b = ($s[$i >> 3] >> ($i & 7)) & 1;
			self::add($p, $p);
			if ($b) {
				self::add($p, $q);
			}
		}
		return $p;
	}

	private static function scalarbase($s)
	{
		$q = array(self::$X, self::$Y, self::gf(1), self::M(self::$X, self::$Y));
		return self::scalarmult($q, $s);
	}

	private static function modL($x)
	{
		$L = self::$L;
		for ($i = 63; $i >= 32; $i--) {
			$carry = 0;
			for ($j = $i - 32; $j < $i - 12; $j++) {
				$x[$j] += $carry - 16 * $x[$i] * $L[$j - ($i - 32)];
				$carry = ($x[$j] + 128) >> 8;
				$x[$j] -= $carry << 8;
			}
			$x[$j] += $carry;
			$x[$i] = 0;
		}
		$carry = 0;
		for ($j = 0; $j < 32; $j++) {
			$x[$j] += $carry - ($x[31] >> 4) * $L[$j];
			$carry = $x[$j] >> 8;
			$x[$j] &= 255;
		}
		for ($j = 0; $j < 32; $j++) {
			$x[$j] -= $carry * $L[$j];
		}
		$r = array();
		for ($i = 0; $i < 32; $i++) {
			$x[$i + 1] += $x[$i] >> 8;
			$r[$i] = $x[$i] & 255;
		}
		return $r;
	}

	// -A from the public key, FALSE when it is not a valid point
	private static function unpackneg($pk)
	{
		$r = array();
		$r[2] = self::gf(1);
		$r[1] = self::unpack25519($pk);
		$num = self::S($r[1]);
		$den = self::M($num, self::$D);
		$num = self::Z($num, $r[2]);
		$den = self::A($r[2], $den);

		$den2 = self::S($den);
		$den4 = self::S($den2);
		$den6 = self::M($den4, $den2);
		$t = self::M($den6, $num);
		$t = self::M($t, $den);

		$t = self::pow2523($t);
		$t = self::M($t, $num);
		$t = self::M($t, $den);
		$t = self::M($t, $den);
		$r[0] = self::M($t, $den);

		$chk = self::M(self::S($r[0]), $den);
		if (self::neq($chk, $num)) {
			$r[0] = self::M($r[0], self::$I);
		}

		$chk = self::M(self::S($r[0]), $den);
		if (self::neq($chk, $num)) {
			return false;
		}

		if (self::par($r[0]) == ($pk[31] >> 7)) {
			$r[0] = self::Z(self::gf(0), $r[0]);
		}

		$r[3] = self::M($r[0], $r[1]);
		ksort($r);
		return $r;
	}

	// TRUE when s, little endian, is lower than the group order L
	private static function canonicalScalar($s)
	{
		for ($i = 31; $i >= 0; $i--) {
			if ($s[$i] < self::$L[$i]) {
				return true;
			}
			if ($s[$i] > self::$L[$i]) {
				return false;
			}
		}
		return false;
	}

	/*
	| @signature	string	64 raw bytes
	| @message	string
	| @publicKey	string	32 raw bytes
	|
	| @return	boolean
	*/
	public static function verify($signature, $message, $publicKey)
	{
		if (PHP_INT_SIZE < 8 || strlen($signature) !== 64 || strlen($publicKey) !== 32) {
			return false;
		}

		$pk = array_values(unpack('C*', $publicKey));
		$sig = array_values(unpack('C*', $signature));
		$R = array_slice($sig, 0, 32);
		$S = array_slice($sig, 32, 32);

		// Reject a malleable signature, same as libsodium
		if (!self::canonicalScalar($S)) {
			return false;
		}

		$q = self::unpackneg($pk);
		if ($q === false) {
			return false;
		}

		$h = array_values(unpack('C*', hash('sha512', substr($signature, 0, 32) . $publicKey . $message, true)));
		$h = self::modL($h);

		$p = self::scalarmult($q, $h);
		self::add($p, self::scalarbase($S));
		$t = self::pack($p);

		return hash_equals(pack('C*', ...$R), pack('C*', ...$t));
	}

	/*
	| Verify a signed file and returns the signed content, FALSE when the file
	| is not valid or the signature doesn't match
	|
	| A signed file is {"alg": "ed25519", "payload": base64, "signature": base64},
	| the signature is of the bytes of the payload, so the content is never
	| parsed before it's verified. The content and its signature travel in the
	| same file, a cache can never serve one without the other. "alg" lets a
	| future version move to a post-quantum algorithm, an algorithm this version
	| doesn't know is refused.
	|
	| @content		string	The signed file
	| @publicKey	string	Public key, base64
	|
	| @return		string|false
	*/
	public static function open($content, $publicKey)
	{
		if (empty($content) || !is_string($content)) {
			return false;
		}

		$json = json_decode($content, true);
		if (!isset($json['alg'], $json['payload'], $json['signature'])
			|| ($json['alg'] !== 'ed25519') || !is_string($json['payload']) || !is_string($json['signature'])) {
			return false;
		}

		$payload = base64_decode($json['payload'], true);
		$signature = base64_decode($json['signature'], true);
		$publicKey = base64_decode($publicKey, true);
		if (($payload === false) || ($signature === false) || ($publicKey === false)) {
			return false;
		}

		return self::verify($signature, $payload, $publicKey) ? $payload : false;
	}
}
