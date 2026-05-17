<?php namespace App\Http\Controllers;

use App\Models\TypePayment;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Exception;

use PaypalServerSdkLib\Authentication\ClientCredentialsAuthCredentialsBuilder;
use PaypalServerSdkLib\Environment;
use PaypalServerSdkLib\PaypalServerSDKClientBuilder;
use PaypalServerSdkLib\Models\Builders\MoneyBuilder;
use PaypalServerSdkLib\Models\Builders\OrderRequestBuilder;
use PaypalServerSdkLib\Models\Builders\PurchaseUnitRequestBuilder;
use PaypalServerSdkLib\Models\Builders\AmountWithBreakdownBuilder;
use PaypalServerSdkLib\Models\Builders\ShippingDetailsBuilder;
use PaypalServerSdkLib\Models\Builders\ShippingOptionBuilder;
use PaypalServerSdkLib\Models\ShippingType;
use PaypalServerSdkLib\Models\OAuthToken;
use Throwable;

class PaypalController extends Controller
{
    private $PAYPAL_CLIENT_ID = null;
    private $PAYPAL_CLIENT_SECRET = null;
    private $PAYPAL_MODE = null;

    private $client = null;

    function __construct()
    {
        $response = null;

        try 
        {
            $typePayment = TypePayment::where("id", 2)->first();
            
            if (isset($typePayment)) 
            {
                $options = json_decode($typePayment->options);

                $this->PAYPAL_CLIENT_ID = $options->paypal_id_user;
                $this->PAYPAL_CLIENT_SECRET = $options->paypal_key;
                if ($options->paypal_test === 1) $this->PAYPAL_MODE = "SANDBOX"; else $this->PAYPAL_MODE = "LIVE";
            }

            $ACCESS_TOKEN = $this->token($this->PAYPAL_CLIENT_ID, $this->PAYPAL_CLIENT_SECRET);
            $oAuthToken = new OAuthToken($ACCESS_TOKEN, "Bearer");

            $this->client = PaypalServerSdkClientBuilder::init()
                ->clientCredentialsAuthCredentials(
                    ClientCredentialsAuthCredentialsBuilder::init(
                        $this->PAYPAL_CLIENT_ID,
                        $this->PAYPAL_CLIENT_SECRET
                    )
                    ->oAuthToken($oAuthToken)
                )
                ->environment(Environment::SANDBOX)
                ->build();
        } 
        catch (Throwable $e) 
        {
            report($e);
        }
    }

    private function token($client_id, $client_secret) 
    {
        $token = Http::asForm()
            ->accept('application/json') 
            ->withBasicAuth($client_id, $client_secret)
            ->post("https://api-m.sandbox.paypal.com/v1/oauth2/token", [
                'grant_type' => 'client_credentials',
            ]);

        $response = json_decode($token);

        return $response->access_token;
    }

    private function handleResponse($response)
    {
        $jsonResponse = json_decode($response->getBody(), true);

        return [
            "jsonResponse" => $jsonResponse,
            "httpStatusCode" => $response->getStatusCode(),
        ];
    }

    /**
     * @return Illuminate\Http\Response
     */
    public function init() 
    {
        header("Content-Type: application/json");

        try     
        {
            $response = [
                "message" => "Server is running",
            ];

            return response()->json($response);
        } 
        catch (Exception $e) 
        {
            echo json_encode(["error" => $e->getMessage()]);
            http_response_code(500);
        }
    }

    /**
     * Create an order to start the transaction.
     * @see https://developer.paypal.com/docs/api/orders/v2/#orders_create
     */
    private function createOrder($data)
    {
        $orderBody = [
            "body" => OrderRequestBuilder::init("CAPTURE", [
                PurchaseUnitRequestBuilder::init(
                    AmountWithBreakdownBuilder::init($data->coin, $data->total)->build()
                )->build(),
            ])->build(),
        ];

        $apiResponse = $this->client->getOrdersController()->ordersCreate($orderBody);

        return $this->handleResponse($apiResponse);
    }

    /**
     * Capture payment for the created order to complete the transaction.
     * @see https://developer.paypal.com/docs/api/orders/v2/#orders_capture
     */
    private function captureOrder($orderID)
    {
        $captureBody = [ "id" => $orderID, ];
        $apiResponse = $this->client->getOrdersController()->ordersCapture($captureBody);

        return $this->paypalHandleResponse($apiResponse);
    }

    /**
     * Create an order to start the transaction.
     * @see https://developer.paypal.com/docs/api/orders/v2/#orders_create
     */
    public function orders()
    {
        header("Content-Type: application/json");
        $data = json_decode(file_get_contents("php://input"));

        try 
        {
            $orderResponse = $this->createOrder($data);
            echo json_encode($orderResponse["jsonResponse"]);
        } 
        catch (Exception $e) 
        {
            echo json_encode(["error" => $e->getMessage()]);
            http_response_code(500);
        }
    }

    /**
     * Capture payment for the created order to complete the transaction.
     * @see https://developer.paypal.com/docs/api/orders/v2/#orders_capture
     */
    public function capture()
    {
        header("Content-Type: application/json");
        $data = json_decode(file_get_contents("php://input"));
        $orderID = $data->orderID;
        
        try 
        {
            $captureResponse = $this->captureOrder($orderID);
            echo json_encode($captureResponse["jsonResponse"]);
        } 
        catch (Exception $e) 
        {
            echo json_encode(["error" => $e->getMessage()]);
            http_response_code(500);
        }
    }

}
