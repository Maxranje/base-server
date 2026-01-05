<?php
class Zy_Helper_Upload {

    const MAX_FILE_SIZE = 10485760;  // 10M

	/**
	 * 解析上传的csv文件
	 */
	public static function getCsvFileContent ($key, $fname) {
        if (empty($_FILES[$key][$fname])) {
			return array();
		}

		$content = array();
		$file = fopen($_FILES[$key][$fname], 'r');  
		while ($data = fgetcsv($file)) {   
			$content[] = $data;  
		}  
		fclose($file);  

		$result = array();
		foreach ($content as $key=>$val){ 
			if (empty($val)) {
				continue;
			}
			$item = array();
			foreach ($val as $k => $v) {
				$item[] = iconv('gb2312' , 'utf-8', $v);  
			}
			$result[] = $item;
		} 
		return $result;
	}

	/**
	 * 上传普通文件
	 */
	public static function saveUploadFile($key, $dir, $fname, $mineType = array())
	{
        // 检查是否有文件上传
        if (!isset($_FILES[$key])) {
            throw new Exception("no valid file");
        }

        $uploadFile = $_FILES[$key];

        // 检查上传是否成功
        if ($uploadFile['error'] !== UPLOAD_ERR_OK) {
            $errorMessage = 'upload failed';
            switch ($uploadFile['error']) {
                case UPLOAD_ERR_INI_SIZE:
                case UPLOAD_ERR_FORM_SIZE:
                    $errorMessage = 'uplod file size exceeded';
                    break;
                case UPLOAD_ERR_PARTIAL:
                    $errorMessage = 'upload file was only partially uploaded';
                    break;
                case UPLOAD_ERR_NO_FILE:
                    $errorMessage = 'upload file was missing';
                    break;
                case UPLOAD_ERR_NO_TMP_DIR:
                    $errorMessage = 'upload no temporary directory';
                    break;
                case UPLOAD_ERR_CANT_WRITE:
                    $errorMessage = 'upload failed to write file';
                    break;
            }
            throw new Exception($errorMessage);
        }

        // 验证文件类型
        // $mineType = ['audio/webm', 'audio/wav', 'audio/mpeg', 'audio/ogg'];
        if (!empty($mineType) &&  !in_array($uploadFile['type'], $mineType)) {
            throw new Exception('upload no support file type: ' . $uploadFile['type']);
        }

        // 限制文件大小（10MB）
        if ($uploadFile['size'] > self::MAX_FILE_SIZE) {
            throw new Exception('upload file size exceeded: ' . $uploadFile['size']);
        }

        // 创建上传目录（如果不存在）
        if (!file_exists($dir)) {
            if (!mkdir($dir, 0755, true)) {
                throw new Exception('upload failed to create directory: ' . $dir);                 
            }
        }

        // 生成安全的文件名
        $saveFilename = pathinfo(basename($uploadFile['name']), PATHINFO_EXTENSION);
        $destination = $dir . DIRECTORY_SEPARATOR . $saveFilename;

        // 移动文件到目标位置
        if (!move_uploaded_file($uploadFile['tmp_name'], $destination)) {
            throw new Zy_Core_Exception('upoad failed to move file: ' . $uploadFile['tmp_name']);
        }

        return $saveFilename;
	}
}
