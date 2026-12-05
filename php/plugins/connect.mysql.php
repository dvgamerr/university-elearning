<?php

class SyncDatabase
{
    private PDO $connection;

    public function __construct()
    {
        $host = getenv('DB_HOST') ?: 'localhost';
        $database = getenv('DB_DATABASE') ?: 'e-learning';
        $username = getenv('DB_USERNAME') ?: 'vhost';
        $password = getenv('DB_PASSWORD');

        try {
            $this->connection = new PDO(
                "mysql:host=$host;dbname=$database;charset=utf8mb4",
                $username,
                $password === false ? '' : $password,
                [
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_STRINGIFY_FETCHES => true,
                ]
            );
        } catch (PDOException $exception) {
            error_log('Legacy database connection failed: ' . $exception->getCode());
            throw new RuntimeException('Legacy database connection failed.');
        }
    }

    public function Query(string $sql, array $values = []): array|int|string|bool
    {
        $sql = trim($sql);
        $operation = strtoupper(strtok($sql, " \r\n\t"));
        foreach ($values as $value) {
            if ($value !== null && !is_scalar($value)) {
                return $operation === 'SELECT' ? [] : false;
            }
        }

        try {
            $statement = $this->connection->prepare($sql);
            $statement->execute($values);

            if ($operation === 'SELECT') {
                if (preg_match('/^SELECT\s+COUNT\s*\(\s*\*\s*\)/i', $sql)) {
                    return $statement->fetchColumn();
                }
                if (preg_match('/\bLIMIT\s+1\s*;?$/i', $sql)) {
                    return $statement->fetch(PDO::FETCH_BOTH) ?: [];
                }
                return $statement->fetchAll(PDO::FETCH_BOTH);
            }
            if ($operation === 'INSERT') {
                return (int) $this->connection->lastInsertId();
            }
            if ($operation === 'UPDATE') {
                return $statement->rowCount();
            }
            return true;
        } catch (PDOException $exception) {
            error_log('Legacy database query failed: ' . $exception->getCode());
            return $operation === 'SELECT' ? [] : false;
        }
    }
}

class ThaiDate
{
	public static function TimeStamp($isHour, $isMinute, $isDay, $isMonth, $isYear)
	{
		return mktime($isHour, $isMinute, 0, $isMonth, $isDay, $isYear);
	}
	
	public static function Full($timestamp)
	{
		$fullMonth = array(0,_January, _February, _March, _April, _Mays, _June, _July, _August, _September, _October, _November, _December);
		
		$isDay = date('d',$timestamp);
		$isMonth = date('n',$timestamp);
		$isYear = date('Y',$timestamp);
		
		return _DATE_DAY.$isDay.' '.$fullMonth[$isMonth]._DATE_PS.($isYear+543);
	}	
	
	public static function Mid($timestamp)
	{
		$fullMonth = array(0,_January, _February, _March, _April, _Mays, _June, _July, _August, _September, _October, _November, _December);
		$isDay = date('d',$timestamp);
		$isMonth = date('n',$timestamp);
		$isYear = date('Y',$timestamp);
		
		return $isDay.' '.$fullMonth[$isMonth].' '.($isYear+543);
	}
}

define("_January","มกราคม");
define("_February","กุมพาพันธ์");
define("_March","มีนาคม");
define("_April","เมษายน");
define("_Mays","พฤษภาคม");
define("_June","มิถุนายน");
define("_July","กรกฏาคม");
define("_August","สิงหาคม");
define("_September","กันยายน");
define("_October","ตุลาคม");
define("_November","พฤษจิกายน");
define("_December","ธันวาคม");
?>
