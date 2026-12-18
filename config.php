
<?php
class Database
{
    private $db = ""; // Menyimpan koneksi database
    private $servername = "localhost"; // alamat server
    private $username = "root"; // nama cust/owner
    private $password = "";
    private $dbname = "furnikaya"; // nama database nya
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO( // menghubungkan php dgn databse sql
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();
        $data = $query->fetchAll();
        return $data;
    }

// ambbil data berdasarkan kondisi tertntu
    public function getWhere($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);
        $s = "SELECT * FROM $tabel WHERE $setCondition";

        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetchAll();
    }

    public function get($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);
        $s = "SELECT * FROM $tabel WHERE $setCondition LIMIT 1";

        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetch();
    }

    public function countWhere($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);
        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $setCondition");
        $query->execute();
        return $query->rowCount();
    }

    public function del($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[$a] = $key . "='" . $value . "'";
            $a++;
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare("DELETE FROM $tabel WHERE $setCondition");
        $query->execute();
        return $query->rowCount();
    }

    public function insert($table, $data = [])
    {
        try {
            $columnsArray = array_keys($data);
            $columnsString = implode(',', $columnsArray);
            $valuesArray = array_values($data);
            $valuesCount = count($valuesArray);
            $valuesPlaceholder = '';

            for ($i = 0; $i < $valuesCount; $i++) {
                $valuesPlaceholder .= '?,';
            }

            $valuesPlaceholder = rtrim($valuesPlaceholder, ',');
            $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";
            $statement = $this->db->prepare($query);
            $statement->execute($valuesArray);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $i = 0;

            foreach ($setvals as $key => $value) {
                $setExp[$i] = $key . "='" . $value . "'";
                $i++;
            }

            $setExp = implode(", ", $setExp);
            $a = 0;

            foreach ($condition as $key => $value) {
                $setCondition[$a] = $key . "='" . $value . "'";
                $a++;
            }

            $setCondition = implode(" AND ", $setCondition);
            $stmt = $this->db->prepare("UPDATE $tabel SET $setExp WHERE $setCondition");
            $stmt->execute();

            return 1;

        } catch (Exception $e) {
            return 0;
        }
    }

    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();
        $data = $query->fetchAll();
        return $data;
    }
}
?>
