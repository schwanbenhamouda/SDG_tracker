<?php
class Integration {
    //  Attributs privés (encapsulation)
    private int $id;
    private int $user_id;
    private string $api_nom;
    private string $type_integration;
    private string $date_integration;
    private  string $status;
    private string $description;
    
    public function __construct(int $id, int $user_id,string $api_nom,string $type_integration,string $date_integration,string $status,string $description ) {
        $this->id=$id;
        $this->user_id=$user_id;
        $this->api_nom=$api_nom;
        $this->type_integration=$type_integration;
        $this->date_integration=$date_integration;
        $this->status=$status;
        $this->description=$description;
    }

    //  Getters et Setters
    public function getId():int{
        return $this->id; 
    }
    public function setId(int $id):void{
        $this->id=$id;
    }
    public function getUserId(): int {
		return $this->user_id;
	}
    public function setUserId(int $user_id):void{
        $this->user_id=$user_id;
    }
    public function getApiNom():string{
        return $this->api_nom; 
    }
    public function setApiNom(string $api_nom):void{
        $this->api_nom=$api_nom;
    }
    public function getTypeIntegration():string{
        return $this->type_integration; 
    }
    public function setTypeIntegration(string $type_integration):void{
        $this->type_integration=$type_integration;
    }
    public function getDateIntegration():string{
        return $this->date_integration; 
    }
    public function setDateIntegration(string $date_integration):void{
        $this->date_integration=$date_integration;
    }

    public function getStatus():string{
        return $this->status; 
    }
    public function setStatus(string $status):void{
        $this->status=$status;
    }
    public function getDescription():string {
        return  $this->description;
    }
    public function setDescription(string $description):void{
        $this->description=$description;
    }
}
?>
