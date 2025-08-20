<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DingConnectController extends Controller
{
    public function utility(Request $request)
    {
        $commissionPercentage = auth()->user()->commission_percentage;
//        $commissionPercentage = 0;
        $countryIso = $request->input('country_iso');
        $regionCode = $request->input('region_code');
        $apiUrl = "https://api.dingconnect.com/api/V1/GetProducts?countryIsos={$countryIso}&regionCodes={$regionCode}";
        $headers = [
            'Accept' => 'application/json',
            'api_key' => '6SWaM9D13ZB5k0iwOwvqtk', // Replace with your actual Authorization token
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        $electricity = [];
        foreach ($data['Items'] as $item) {
            $benefits = $item['Benefits'];
            if (in_array("Utility", $benefits) && in_array("Electricity", $benefits)) {
                $electricity[] = $item;
            }
        }
        $electricityArray = [];
        if (count($electricity) > 0) {
            foreach ($electricity as $item) {
                $meterId = ''; // Initialize a variable to store the "Name" value
                // Iterate through the "SettingDefinitions" array to find "Name" as "MeterId"
                foreach ($item['SettingDefinitions'] as $definition) {
                    if ($definition['Name'] === 'MeterId') {
                        $meterId = $definition['Name']; // Assign the "Name" value to $meterId
                        break; // Break the loop once "MeterId" is found
                    }
                }
                $electricityArray[] = [
                    'SkuCode' => $item['SkuCode'],
                    'provideCode' => $item['ProviderCode'],
                    'DefaultDisplayText' => $item['DefaultDisplayText'],
                    'MaxSendValue' => (float)number_format($item['Maximum']['SendValue'] + (($item['Maximum']['SendValue'] / 100) * $commissionPercentage), 3),
                    'MaxSendValueToDing' => $item['Maximum']['SendValue'],
                    'MinSendValue' => (float)number_format($item['Minimum']['SendValue'] + (($item['Minimum']['SendValue'] / 100) * $commissionPercentage), 3),
                    'MinSendValueToDing' => $item['Minimum']['SendValue'],
                    'SendCurrencyIso' => $item['Minimum']['SendCurrencyIso'],
                    'ReceiveCurrencyIso' => $item['Minimum']['ReceiveCurrencyIso'],
                    'commissionPercentage' => $commissionPercentage,
                    'MeterName' => $meterId, // Include the "Name" field in your result
                ];
            }

        }
        $result = [
            'Electricity' => $electricityArray,
        ];
        return response()->json($result);
    }
    public function getElectricityProvider(Request $request)
    {
        $providerCode = $request->providerCode;
        $countryIso = $request->countryIso;
        $apiUrlBase = 'https://api.dingconnect.com/api/V1/GetProviders';
        $apiUrl = "{$apiUrlBase}?providerCodes={$providerCode}&countryIsos={$countryIso}";

        // Headers for the API request
        $headers = [
            'Accept' => 'application/json',
            'api_key' => '6SWaM9D13ZB5k0iwOwvqtk', // Replace with your actual Authorization token
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        $providerArray[] = [
            'Name' => $data['Items'][0]['Name'],
            'LogoUrl' => $data['Items'][0]['LogoUrl'],
        ];
        return $providerArray;
    }
    public function EstimatePrices(Request $request)
    {
        $batchItemRef = Str::random(10);
        // API endpoint URL
        $apiUrl = "https://api.dingconnect.com/api/V1/EstimatePrices";
        $transferAmountini = $request->input('sending_value');
        $SendCurrencyIso = $request->input('sending_currency_ios');
        $skuCode=$request->input('sku_code');
        $commissionPercentage = Auth::user()->commission_percentage;
        if ($commissionPercentage!== "NaN") {
            $transferAmount = 1 + ($commissionPercentage / 100);
            $transferAmount = $transferAmountini / $transferAmount;
        } else {

            $transferAmount = $transferAmountini;
        }
        $requestData = [
            [
                "SendValue" => $transferAmount,
                "SendCurrencyIso" => $SendCurrencyIso,
                "SkuCode" => $skuCode,
                "BatchItemRef" => $batchItemRef,
            ]
        ];
        $headers = [
            "Content-Type" => "application/json",
            "api_key" => "6SWaM9D13ZB5k0iwOwvqtk"
        ];
        $response = Http::withHeaders($headers)
            ->post($apiUrl, $requestData);
        if ($response->successful()) {
            $responseData = $response->json();
            return $responseData;
        } else {
            $errorResponse = [
                'error' => 'API request failed',
                'status' => $response->status(),
                'body' => $response->body(),
            ];
            return $errorResponse;
        }
    }
    public function getcountry()
    {
        // API URL
        $apiUrl = 'https://api.dingconnect.com/api/V1/GetCountries';

        // Headers for the API request
        $headers = [
            'Accept' => 'application/json',
            'Authorization' => '6SWaM9D13ZB5k0iwOwvqtk', // Replace with your actual Authorization token
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        $countryData = $data['Items'];
        return $countryData;
    }
    public function getcurrency()
    {
        // API URL
        $apiUrl = 'https://api.dingconnect.com/api/V1/GetCurrencies';

        // Headers for the API request
        $headers = [
            'Accept' => 'application/json',
            'Authorization' => '6SWaM9D13ZB5k0iwOwvqtk', // Replace with your actual Authorization token
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        $countryData = $data['Items'];
        return $countryData;
    }

    public function getregions(Request $request)
    {
        $countryIsos = $request->input("countryIsos", null);
        $apiUrlBase = 'https://api.dingconnect.com/api/V1/GetRegions';
        $apiUrl = "{$apiUrlBase}?countryIsos={$countryIsos}";
        $headers = [
            'Content-Type' => 'application/json',
            'api_key' => '6SWaM9D13ZB5k0iwOwvqtk',
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        return $data['Items'];
    }

    public function getprovider(Request $request)
    {
        $phoneNumber = $request->input("accountNumber", null);
        $phoneNumber = str_replace(' ', '', $phoneNumber);
        $apiUrlBase = 'https://api.dingconnect.com/api/V1/GetProviders';
        $apiUrl = "{$apiUrlBase}?accountNumber={$phoneNumber}";
        $headers = [
            'Content-Type' => 'application/json',
            'api_key' => '6SWaM9D13ZB5k0iwOwvqtk',
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        return $data;
    }

    public function getproduct(Request $request)
    {
        $commissionPercentage = auth()->user()->commission_percentage;
        $countryIos = $request->input("countryIsos", null);
        $regionCode = $request->input("regionCodes", null);
        $phoneNumber = $request->input("accountNumber", null);
        $phoneNumber = str_replace(' ', '', $phoneNumber);
        $apiUrlBase = 'https://api.dingconnect.com/api/V1/GetProducts';
        $apiUrl = "{$apiUrlBase}?countryIsos={$countryIos}&regionCodes={$regionCode}&accountNumber={$phoneNumber}";
        $headers = [
            'Content-Type' => 'application/json',
            'api_key' => '6SWaM9D13ZB5k0iwOwvqtk',
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        $bundle = [];
        $topUp = [];
        $dataPackage = [];

        foreach ($data['Items'] as $item) {
            $benefits = $item['Benefits'];

            if (in_array("Mobile", $benefits) && in_array("Minutes", $benefits) && in_array("Data", $benefits)) {
                $bundle[] = $item;
            } elseif (in_array("Mobile", $benefits) && in_array("Minutes", $benefits)) {
                $topUp[] = $item;
            } elseif (in_array("Mobile", $benefits) && in_array("Data", $benefits)) {
                $dataPackage[] = $item;
            }
            // Add more conditions for other cases if needed
        }
        $bundleArray = [];
        $topUpArray =[];
        $topUpArray2 = [];
        $DataArray = [];

        foreach ($bundle as $item) {
            $bundleArray[] = [
                'SkuCode' => $item['SkuCode'],
                'DefaultDisplayText' => $item['DefaultDisplayText'],
                'MaxSendValue' =>(float)  number_format($item['Maximum']['SendValue'] + (($item['Maximum']['SendValue']/100)*$commissionPercentage),3),
                'MaxSendValueToDing' => $item['Maximum']['SendValue'],
                'MinSendValue' =>(float)  number_format($item['Minimum']['SendValue'] + (($item['Minimum']['SendValue']/100)*$commissionPercentage),3),
                'MinSendValueToDing' => $item['Minimum']['SendValue'],
                'SendCurrencyIso' => $item['Minimum']['SendCurrencyIso'],
                'ReceiveCurrencyIso' => $item['Minimum']['ReceiveCurrencyIso'],
                'commissionPercentage' =>$commissionPercentage,
            ];
        }
        foreach ($dataPackage as $item) {
            $DataArray[] = [
                'SkuCode' => $item['SkuCode'],
                'DefaultDisplayText' => $item['DefaultDisplayText'],
                'MaxSendValue' =>(float)  number_format($item['Maximum']['SendValue'] + (($item['Maximum']['SendValue']/100)*$commissionPercentage),3),
                'MaxSendValueToDing' => $item['Maximum']['SendValue'],
                'MinSendValue' =>(float)  number_format($item['Minimum']['SendValue'] + (($item['Minimum']['SendValue']/100)*$commissionPercentage),3),
                'MinSendValueToDing' => $item['Minimum']['SendValue'],
                'SendCurrencyIso' => $item['Minimum']['SendCurrencyIso'],
                'ReceiveCurrencyIso' => $item['Minimum']['ReceiveCurrencyIso'],
                'commissionPercentage' =>$commissionPercentage,
            ];
        }
        if (count($topUp) > 1)
        {
            foreach ($topUp as $item) {
                $topUpArray2[] = [
                    'SkuCode' => $item['SkuCode'],
                    'DefaultDisplayText' => $item['DefaultDisplayText'],
                    'MaxSendValue' =>(float)  number_format($item['Maximum']['SendValue'] + (($item['Maximum']['SendValue']/100)*$commissionPercentage),3),
                    'MaxSendValueToDing' => $item['Maximum']['SendValue'],
                    'MinSendValue' =>(float)  number_format($item['Minimum']['SendValue'] + (($item['Minimum']['SendValue']/100)*$commissionPercentage),3),
                    'MinSendValueToDing' => $item['Minimum']['SendValue'],
                    'SendCurrencyIso' => $item['Minimum']['SendCurrencyIso'],
                    'ReceiveCurrencyIso' => $item['Minimum']['ReceiveCurrencyIso'],
                    'commissionPercentage' =>$commissionPercentage,
                ];
            }
        }else
        {
            foreach ($topUp as $item) {
                $topUpArray[] = [
                    'SkuCode' => $item['SkuCode'],
                    'DefaultDisplayText' => $item['DefaultDisplayText'],
                    'MaxSendValue' =>(float)  number_format($item['Maximum']['SendValue'] + (($item['Maximum']['SendValue']/100)*$commissionPercentage),3),
                    'MaxSendValueToDing' => $item['Maximum']['SendValue'],
                    'MinSendValue' =>(float)  number_format($item['Minimum']['SendValue'] + (($item['Minimum']['SendValue']/100)*$commissionPercentage),3),
                    'MinSendValueToDing' => $item['Minimum']['SendValue'],
                    'SendCurrencyIso' => $item['Minimum']['SendCurrencyIso'],
                    'ReceiveCurrencyIso' => $item['Minimum']['ReceiveCurrencyIso'],
                    'commissionPercentage' =>$commissionPercentage,
                ];
            }
        }
        $result = [
            'bundleArray' => $bundleArray,
            'topUpArray2' => $topUpArray2,
            'topUpArray' => $topUpArray,
            'dataPackageArray' => $DataArray,
        ];
        return response()->json($result);
    }

    public function sendtransfer(Request $request)
    {
        // API URL
        $apiUrl = 'https://api.dingconnect.com/api/V1/SendTransfer';
        // Headers for the API request
        $headers = [
            'Accept' => 'application/json',
            'Authorization' => '6SWaM9D13ZB5k0iwOwvqtk', // Replace with your actual Authorization token
        ];
        $response = Http::withHeaders($headers)->get($apiUrl);
        $data = $response->json();
        $countryData = $data['Items'];
        return $countryData;
    }
}
