<?php
include("model/participant.php");
class Model
{
    private $database;



    public function save($tab)
    {

        $database = "model/database.json";
        $buffer = fopen($database, 'a+');
        if (filesize($database) === 0) {
            $table = json_encode(array());
            file_put_contents($database, $table);
        }
        $table = json_decode(file_get_contents($database));

        if (array_push($table, $tab) >= 1) {
            $table = json_encode($table, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_SLASHES);
            file_put_contents($database, $table);
            return true;
        } else {
            return false;
        }
        $buffer . close();
    }

    public function read()
    {
        $database = "model/database.json";
        $buffer = fopen($database, 'a+');
        $result = json_decode(file_get_contents($database), true);
        if (empty($result)) {
            $message = "Aucune Proposition pour le moment.";
        } else {
            $table = [];
            $id = 0;
            foreach ($result as $row) {
                $table[] = $row;
                $id++;
            }
            return $table;
        }
    }
    public function isAdmin($tab)
    {
        $infos = json_decode(file_get_contents("model/admin.json"), true);

        if ($infos["username"] == $tab["username"] && $infos["password"] == $tab["password"]) {
            return true;
        } else {
            return false;
        }
    }
}
