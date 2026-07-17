<?php

class Payment
{
    // Properties
    private int  $paymentId;
    private int $rentalId;
    private  float $amount;
    private  string $paymentMethod;
    private string  $paymentDate;

    // Constructor
    public function __construct(
        int $paymentId,
        int $rentalId,
        float $amount,
        string $paymentMethod,
        string                                                              $paymentDate
    ) {
        $this->paymentId = $paymentId;
        $this->rentalId = $rentalId;
        $this->amount = $amount;
        $this->paymentMethod = $paymentMethod;
        $this->paymentDate = $paymentDate;
    }

    // Getters

    public function getPaymentId()
    {
        return $this->paymentId;
    }

    public function getRentalId()
    {
        return $this->rentalId;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function getPaymentMethod()
    {
        return $this->paymentMethod;
    }

    public function getPaymentDate()
    {
        return $this->paymentDate;
    }

    // Setters

    public function setRentalId( int $rentalId)
    {
        $this->rentalId = $rentalId;
    }

    public function setAmount(float $amount)
    {
        $this->amount = $amount;
    }

    public function setPaymentMethod(string $paymentMethod)
    {
        $this->paymentMethod = $paymentMethod;
    }

    public function setPaymentDate(string $paymentDate)
    {
        $this->paymentDate = $paymentDate;
    }
}

?>