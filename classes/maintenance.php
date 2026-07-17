<?php

class Maintenance
{
    private int $maintenanceId;
    private int $vehicleId;
    private string $serviceDate;
    private string $description;
    private float $cost;

    public function __construct(
        int $maintenanceId,
        int $vehicleId,
        string $serviceDate,
        string $description,
        float $cost
    ) {
        $this->maintenanceId = $maintenanceId;
        $this->vehicleId = $vehicleId;
        $this->serviceDate = $serviceDate;
        $this->description = $description;
        $this->cost = $cost;
    }

    public function getMaintenanceId()
    {
        return $this->maintenanceId;
    }

    public function getVehicleId()
    {
        return $this->vehicleId;
    }

    public function getServiceDate()
    {
        return $this->serviceDate;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getCost()
    {
        return $this->cost;
    }
    public function setVehicleId( int $vehicleId)
    {
        $this->vehicleId = $vehicleId;
    }

    public function setServiceDate(string $serviceDate)
    {
        $this->serviceDate = $serviceDate;
    }

    public function setDescription(string $description)
    {
        $this->description = $description;
    }

    public function setCost(float $cost)
    {
        $this->cost = $cost;
    }
}

?>