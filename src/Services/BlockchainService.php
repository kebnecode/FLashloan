<?php

namespace App\Services;

use Web3\Web3;
use Web3\Contract;
use Web3\Utils;

class BlockchainService
{
    private $web3;
    private $contract;
    private $contractAddress;

    public function __construct()
    {
        $this->web3 = new Web3($_ENV['RPC_URL']);
        $this->contractAddress = $_ENV['CONTRACT_ADDRESS'];
    }

    public function setContract($abi)
    {
        $this->contract = new Contract($this->web3->provider, $abi);
        $this->contract->at($this->contractAddress);
    }

    public function getBalance($address)
    {
        return $this->web3->eth->getBalance($address, function ($err, $balance) {
            if ($err !== null) {
                throw new \Exception("Error getting balance: " . $err->getMessage());
            }
            return Utils::fromWei($balance->toString(), 'ether');
        });
    }

    public function sendTransaction($from, $to, $value, $privateKey)
    {
        $transaction = [
            'from' => $from,
            'to' => $to,
            'value' => Utils::toWei($value, 'ether')->toString(),
            'gas' => '21000',
            'gasPrice' => '20000000000'
        ];

        return $this->web3->eth->sendTransaction($transaction, function ($err, $transactionHash) {
            if ($err !== null) {
                throw new \Exception("Error sending transaction: " . $err->getMessage());
            }
            return $transactionHash;
        });
    }

    public function callContractMethod($method, $params = [], $from = null)
    {
        $options = [];
        if ($from) {
            $options['from'] = $from;
        }

        return $this->contract->send($method, $params, $options, function ($err, $result) {
            if ($err !== null) {
                throw new \Exception("Error calling contract method: " . $err->getMessage());
            }
            return $result;
        });
    }

    public function getTransactionReceipt($transactionHash)
    {
        return $this->web3->eth->getTransactionReceipt($transactionHash, function ($err, $receipt) {
            if ($err !== null) {
                throw new \Exception("Error getting transaction receipt: " . $err->getMessage());
            }
            return $receipt;
        });
    }

    public function isValidAddress($address)
    {
        return Utils::isAddress($address);
    }

    public function getGasPrice()
    {
        return $this->web3->eth->getGasPrice(function ($err, $gasPrice) {
            if ($err !== null) {
                throw new \Exception("Error getting gas price: " . $err->getMessage());
            }
            return Utils::fromWei($gasPrice->toString(), 'gwei');
        });
    }
}