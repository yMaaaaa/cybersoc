<?php
Class Intervetion {
    private int $id;
    private int $analyseId;
    private int $incidentId;
    private string $dateIntervention;
    private int $dureeMinutes;
    private string $action;
    
    public function __construct(int $id, int $analyseId, int $incidentId, string $dateIntervention, int $dureeMinutes, string $action){
        $this->id = $id;
        $this->analyseId = $analyseId;
        $this->incidentId = $incidentId;
        $this->dateIntervention = $dateIntervention;
        $this->dureeMinutes = $dureeMinutes;
        $this->action = $action;
    }

    public function getId(){
            return $this->id;
    }

    public function getAnalyseId(){
        return $this->analyseId;
    }

    public function getIncidentId(){
        return $this->incidentId;
    }

    public function getDateIntervention(){
        return $this->dateIntervention;
    }

    public function getDureeMinutes(){
        return $this->dureeMinutes;
    }

    public function getAction(){
        return $this->action;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setAnalyseId(int $analyseId): void {
        $this->analyseId = $analyseId;
    }

    public function setIncidentId(int $incidentId): void {
        $this->incidentId = $incidentId;   
    }

    public function setDateIntervention(string $dateIntervention): void {
        $this->dateIntervention = $dateIntervention;
    }

    public function setDureeMinutes(int $dureeMinutes): void {
        $this->dureeMinutes = $dureeMinutes;
    }

    public function setAction(string $action): void {
        $this->action = $action;
    }
}