<?
class Zotero_StorageFileInfo {
	public $storageFileID;
	public $hash;
	public $filename;
	public $mtime;
	public $size;
	public $contentType;
	public $charset;
	public $zip = false;
	public $itemHash;
	public $itemFilename;
	public $lastAdded;
	// storageUploadQueue columns
	public $uploadKey;
	public $userID;
	public $time;

	/**
	 * Parse an S3 object key in any of the formats used over time:
	 *
	 *   <md5>                   current format (content-addressed, Storage::getUploadPOSTData)
	 *   <md5>/<filename>        legacy
	 *   <md5>/c/<filename>      legacy, zipped
	 *
	 * For the current format only the hash is known, so $filename stays null.
	 */
	public function parseFromS3Key($key) {
		if (preg_match('%^([a-f0-9]{32})$%', $key, $matches)) {
			$this->hash = $matches[1];
			$this->filename = null;
			$this->zip = false;
			return;
		}
		if (preg_match('%^([a-f0-9]{32})/(c/)?(.+)$%', $key, $matches)) {
			$this->hash = $matches[1];
			$this->zip = !empty($matches[2]);
			$this->filename = $matches[3];
			return;
		}
		throw new Exception("Invalid S3 key '$key'");
	}
	
	public function toJSON() {
		return json_encode(get_object_vars($this));
	}
}
