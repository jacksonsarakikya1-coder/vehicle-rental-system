<?php

class Booking
{
    private int $bookingId;
    private int $customerId;
    private int $vehicleId;
    private string $bookingDate;
    private string $pickupDate;
    private string $returnDate;

    public function __construct(
        int $bookingId,
        int $customerId,
        int $vehicleId,
        string $bookingDate,
        string $pickupDate,
        string $returnDate
    ) {
        $this->bookingId = $bookingId;
        $this->customerId = $customerId;
        $this->vehicleId = $vehicleId;
        $this->bookingDate = $bookingDate;
        $this->pickupDate = $pickupDate;
        $this->returnDate = $returnDate;
    }

    public function getBookingId()
    {
        return $this->bookingId;
    }

    public function getCustomerId()
    {
        return $this->customerId;
    }

    public function getVehicleId()
    {
        return $this->vehicleId;
    }

    public function getBookingDate()
    {
        return $this->bookingDate;
    }

    public function getPickupDate()
    {
        return $this->pickupDate;
    }

    public function getReturnDate()
    {
        return $this->returnDate;
    }

    public function setCustomerId( int $customerId)
    {
        $this->customerId = $customerId;
    }

    public function setVehicleId(int $vehicleId)
    {
        $this->vehicleId = $vehicleId;
    }

    public function setBookingDate(string $bookingDate)
    {
        $this->bookingDate = $bookingDate;
    }

    public function setPickupDate(string $pickupDate)
    {
        $this->pickupDate = $pickupDate;
    }

    public function setReturnDate(string $returnDate)
    {
        $this->returnDate = $returnDate;
    }
}

?>