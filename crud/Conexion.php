<?php
    class Conexion{
        public function conectar(){
            return mysqli_connect(
                "localhost",
                "root",
                "",
                "crud1"
            );
        }
    }


?>