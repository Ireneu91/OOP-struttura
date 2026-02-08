<?php

class Database {
    static protected $instance = null;
    /**** MySql Db config ***/
    protected $dbDriver = "mysql";
    protected $dbSchema = "";
    protected $dbUser = "";
    protected $dbPassword = "";
    protected $dbHost = "";
    static protected $db = null;

    function __construct(){

        $this->dbSchema = MYSQL_DB_SCHEMA;
        $this->dbUser = MYSQL_DB_USER;
        $this->dbPassword = MYSQL_DB_PASSWORD;
        $this->dbHost = MYSQL_DB_HOST;
        $dsn = $this->dbDriver.":host=".$this->dbHost.";dbname=".$this->dbSchema.";charset=utf8";
        try {
                self::$db = new PDO($dsn, $this->dbUser, $this->dbPassword,
                array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC));
        } 
        catch (PDOException $e) {
                die("Could not connect to the database $this->dbSchema :" . $e->getMessage());
        }
    }

    function __call($method,$args){       
        if(self::$db && method_exists(self::$db, $method)){
            return call_user_func_array([self::$db,$method],$args);
        }
        return null;
    }

    static function getDb(){
        return self::$db;
    }

    static function instance(){
        if(self::$instance)
            return self::$instance;
        self::$instance = new Database();
        return self::$instance;
    }

    function buildOrderBy($orderBy=[],$orderMode=[]){
        if(is_array($orderMode) && count($orderBy)!=count($orderMode))
            return false;
        $output='';
        if(is_string($orderMode)){
            $output = implode(", ",$orderBy)." ".$orderMode;
        }
        else if(empty($orderMode)){
            $output = implode(", ",$orderBy);
        } 
        else if(is_array($orderMode)){
            $_out=[];
            foreach($orderBy as $i=>$col){
                $_out[]=$col." ".$orderMode[$i];
            }
            $output = implode(", ",$_out);
        }
        return $output;
    }

function buildWhere($where=[], &$bind=[]){
    $_where=[];
    foreach( $where as $col=>$v){
        if(!is_array($v))
        {
                $_where[]= $col." = ?";
                $bind[]=$v;
        }
        else{
            if(count($v)==2) //['op','valore']
            {
                //a in (val1, val2, val3)
                switch($v[0]){
                    case 'in':
                        if(is_array($v[1]))
                         {
                               $values = array_fill(0,count($v[1]),'?');
                               $v[1]="(".implode(", ",$values).")";
                               $bind = array_merge($bind, $values);
                         }
                        else if(is_string($v[1])){
                            $v[1]=trim("(",$v[1]);
                            $v[1]=trim(")",$v[1]);
                            $bind[]=$v[1];
                            $v[1]="(?)";
                        }
                    break;
                     case 'like':
                         if(is_string($v[1])){
                            $v[1]=trim("'",$v[1]);
                            $v[1]=trim("\"",$v[1]);
                            $v[1]="''".$v[1]."'";
                        }
                    break;
                }
                $_where[]= $col." ".$v[0]." '".$v[1]."'";
            }
            if(count($v)==1) //['op']
                 $_where[]= $col." ".$v[0];
        }
    }
    $where = implode(" and ", $_where);
    return $where;
    //where a = 1 and b = 2
    //where a is null | not null
    //where a > 1 and b between x and y and c in (1,2,3) and s like '%poppo%' and max(d)=>1
    //['a'=>['>',1],"b"=>2,'max(d)'=>['=',1],'a'=>['is null'],'b'=>['like',"%pluto"]];
}

function insert($table, array $fields=[], $pk = null)
{
    //INSERT INTO `utenti`(`uid`, `nome`, `cognome`, `data_nascita`) 
    // VALUES ('[value-1]','[value-2]','[value-3]','[value-4]')
    if(!$table)
        return 0;
    if(count($fields)==0)  //is_empty
        return 0;
    $columns = implode(", ",array_keys($fields));
    $values = array_values($fields);
    $placeholders = implode(", ",array_fill(0,count($values),"?"));   
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
     try{          
            $sth = self::$db->prepare($sql);
            if($sth->execute($values))
            {
                if($pk)
                    $res = self::$db->lastInsertId($pk);
                else
                    $res = self::$db->lastInsertId();
            }
            else
                $res = 0;
     }
     catch (PDOException $e){
            $res=0;
        //Tracciare l'errore su un file di log
     }
     return intval($res);
}

function update($table, array $where=[], array $fields=[])
{
    //UPDATE `utenti` 
    // SET `uid`='[value-1]',`nome`='[value-2]',`cognome`='[value-3]',`data_nascita`='[value-4]' WHERE CONDIZIONE
    if(!$table)
        return 0;
    if(count($fields)==0)  //is_empty
        return 0;
    $assignments=[];
    $columns = array_keys($fields);
    foreach($columns as $col){
        $assignments[]=$col."= ?";
    }
    $assignments = implode(", ",$assignments);
    $bind= array_values($fields);   
    $where = $this->buildWhere($where,$bind);
    $sql = "UPDATE $table SET $assignments WHERE $where";   
    try{          
            $sth = self::$db->prepare($sql);
            if($sth->execute($bind))
                $res = $sth->rowCount();
            else
                $res = 0;
     }
     catch (PDOException $e){
            $res=0;
        //Tracciare l'errore su un file di log
     }
     return intval($res);
}

function delete($table, array $where=[])
{
    //DELETE FROM `utenti` WHERE CONDIZIONE
    if(!$table)
        return 0;
    
    $bind= [];   
    $where = $this->buildWhere($where,$bind);
    $sql = "DELETE FROM $table WHERE $where";
    try{          
            $sth = self::$db->prepare($sql);
            if($sth->execute($bind))
                $res = $sth->rowCount();
            else
                $res = 0;
     }
     catch (PDOException $e){
            $res=0;
        //Tracciare l'errore su un file di log
     }
     return intval($res);
}

function select($table, array $fields=[], array $where=[], array $orderBy=[], array $orderMode=[],$limit="")
{
    if(!$table)
        return null;

    if(count($fields)==0)  //is_empty
        $fields = '*';
    else
        $fields = implode(", ",$fields); //["a","b"] ==> a, b
    $bind=[];
    $where = $this->buildWhere($where,$bind);
    $orderBy = $this->buildOrderBy($orderBy,$orderMode);
    if(empty($where))
        $where = 1;
    $sql = "select $fields from 
        $table 
        where $where";
    
    if($orderBy)
        $sql.=" order by ".$orderBy;
    
     if($limit)
        $sql.=" limit ".$limit;
  
     try{
          
            $sth = self::$db->prepare($sql);
            $sth->execute($bind);
            $res = $sth->fetchAll();

     }
     catch (PDOException $e){
            $res=[];
        //Tracciare l'errore su un file di log
     }
     return $res;
}

}
