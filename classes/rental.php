<?php

class Rental
{
    // Properties
    private int $rentalId;
    private int $bookingId;
    private DateTime $rentalDate;
    private DateTime $expectedReturn;
    private DateTime $actualReturn;
    private float $totalCost;

    // Constructor
    public function __construct(
        int $rentalId,
        int $bookingId,
        DateTime $rentalDate,
        DateTime $expectedReturn,
        DateTime $actualReturn,
        float $totalCost
    ) {
        $this->rentalId = $rentalId;
        $this->bookingId = $bookingId;
        $this->rentalDate = $rentalDate;
        $this->expectedReturn = $expectedReturn;
        $this->actualReturn = $actualReturn;
        $this->totalCost = $totalCost;
    }

    // Getters

    public function getRentalId()
    {
        return $this->rentalId;
    }

    public function getBookingId()
    {
        return $this->bookingId;
    }

    public function getRentalDate()
    {
        return $this->rentalDate;
    }

    public function getExpectedReturn()
    {
        return $this->expectedReturn;
    }

    public function getActualReturn()
    {
        return $this->actualReturn;
    }

    public function getTotalCost()
    {
        return $this->totalCost;
    }

    // Setters

    public function setBookingId(int $bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function setRentalDate(DateTime $rentalDate)
    {
        $this->rentalDate = $rentalDate;
    }

    public function setExpectedReturn(DateTime $expectedReturn)
    {
        $this->expectedReturn = $expectedReturn;
    }

    public function setActualReturn(DateTime $actualReturn)
    {
        $this->actualReturn = $actualReturn;
    }

    public function setTotalCost(float $totalCost)
    {
        $this->totalCost = $totalCost;
    }
}

?>
