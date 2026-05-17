<?php namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\TypePayment;

class TPVirtualBBVAController extends Controller
{
	/***
	 * Construct object
	 */
	public function __construct()
	{
		// __construct
	}

	/**
	 * Create object redsys api.
	 */
	public function create(Request $request)
	{
		$fuc = null;
		$terminal = null;
		$kc = null;
		$mode = null;
		$url = null;
		$coin = null;
		$language = null;
		$id = time();

		$typePayment = json_decode(TypePayment::where("id", 1)->first());

		if (isset($typePayment))
		{
			$options = json_decode($typePayment->options);
			$mode = $options->card_test;
			$fuc = $options->card_code_fuc;
			$terminal = $options->card_terminal_number;

			// Clave recuperada de CANALES
			$kc = $options->card_secret_key;

			if ($mode === 1) $url = $options->card_url_test;
			if ($mode === 0) $url = $options->card_url_prod;
		}

		$coin = json_decode(json_encode($this->search_coins($request->coin, $request)));
		$language = json_decode(json_encode($this->search_languages($request->language, $request)));

		# TPV Virtual BBVA.
		$redsysAPI = new RedsysAPI();

		// Parameters
      $redsysAPI->setParameter("DS_MERCHANT_AMOUNT", $request->amount);
      $redsysAPI->setParameter("DS_MERCHANT_ORDER", $id);
      $redsysAPI->setParameter("DS_MERCHANT_MERCHANTCODE", $fuc);
      $redsysAPI->setParameter("DS_MERCHANT_CURRENCY", $coin->id);
      $redsysAPI->setParameter("DS_MERCHANT_TRANSACTIONTYPE", $request->trans);
      $redsysAPI->setParameter("DS_MERCHANT_TERMINAL", $terminal);
      $redsysAPI->setParameter("DS_MERCHANT_MERCHANTURL", $url);
      $redsysAPI->setParameter("DS_MERCHANT_URLOK", $request->urlOKKO);
      $redsysAPI->setParameter("DS_MERCHANT_URLKO", $request->urlOKKO);

      // Datos de configuración
      $version = "HMAC_SHA256_V1";

      // Se generan los parámetros de la petición
      $params = $redsysAPI->createMerchantParameters();
      $signature = $redsysAPI->createMerchantSignature($kc);

		$response = [
			"url" => $url,
			"version" => $version,
			"params" => $params,
			"signature" => $signature,
		];

		return response()->json($response);
	}

	/**
	 * Get list coins
	 * 
	 */
	public function get_coins(Request $request)
	{
		return response()->json($this->coins($request));
	}

	/**
	 * Get coin
	 * 
	 */
	public function get_coin(Request $request)
	{
		return response()->json($this->search_coins($request->code, $request));
	}

	/**
	 * Search coins
	 * 
	 */
	public function search_coins($code, Request $request)
	{
		$coins = $this->coins($request);
		$index = array_search($code, array_column($coins, "code"));

		return $coins[$index];
	}

	/**
	 * List coins
	 * 
	 */
	public function coins(Request $request)
	{
		$coins = [
			["id" => "840", "code" => "GBP", "name" => "DOLAR U.S.A. USD 826 POUND STERLING GBP"],
			["id" => "392", "code" => "ARP", "name" => "YEN JPY 32 ARGENTINE AUSTRAL ARP"],
			["id" => "36", "code" => "CAD", "name" => "AUSTRALIAN DOLLAR AUD 124 CANADIAN DOLLAR CAD"],
			["id" => "152", "code" => "COP", "name" => "CHILEAN PESO CLP 170 COLOMBIAN PESO COP"],
			["id" => "188", "code" => "INR", "name" => "COSTA RICA COLON CRC 356 INDIAN RUPEE INR"],
			["id" => "484", "code" => "PEI", "name" => "MEXICAN PESO MXP 604 PERU INTI PEI"],
			["id" => "756", "code" => "UYP", "name" => "SWISS FRANC CHF 858 URUGUAYAN PESO UYP"],
			["id" => "986", "code" => "TRY", "name" => "BRAZILIAN REAL BRL 949 TURKISH LIRA TRY"],
			["id" => "8", "code" => "DZD", "name" => "LEK ALL 12 ALGERIAN DINAR DZD"],
			["id" => "24", "code" => "MON", "name" => "ANGOLA KWANZA AOK 30 PROBANDO DESA MON"],
			["id" => "31", "code" => "ARP", "name" => "AZERBAIJANIAN MANAT AZM 32 ARGENTINE AUSTRAL ARP"],
			["id" => "36", "code" => "BSD", "name" => "AUSTRALIAN DOLLAR AUD 44 BAHAMIAN DOLLAR BSD"],
			["id" => "48", "code" => "BDT", "name" => "BAHRAINI DINAR BHD 50 TAKA BDT"],
			["id" => "51", "code" => "BBD", "name" => "ARMENIAN DRAM AMD 52 BARBADOS DOLLAR BBD"],
			["id" => "60", "code" => "BTN", "name" => "BERMUDAN DOLLAR BMD 64 NGULTRUM BTN"],
			["id" => "68", "code" => "BAD", "name" => "BOLIVIAN PESO BOP 70 DINAR BAD"],
			["id" => "72", "code" => "BRC", "name" => "PULA BWP 76 CRUZEIRO BRC"],
			["id" => "84", "code" => "084", "name" => "BELIZE DOLLAR 084"],
			["id" => "90", "code" => "SBD", "name" => "SOLOMON ISLANDS DOLL SBD"],
			["id" => "96", "code" => "BGL", "name" => "BRUNEI DOLLAR BND 100 LEV BGL"],
			["id" => "104", "code" => "BIF", "name" => "KYAT BUK 108 BURUNDI FRANC BIF"],
			["id" => "112", "code" => "KHR", "name" => "BELARUSSIAN RUBLE BYB 116 RIEL KHR"],
			["id" => "124", "code" => "CVE", "name" => "CANADIAN DOLLAR CAD 132 CAPE VERDE ESCUDO CVE"],
			["id" => "136", "code" => "LKR", "name" => "CAYMAN ISLANDS DOLLA KYD 144 SRI LANKA RUPEE LKR"],
			["id" => "152", "code" => "CNY", "name" => "CHILEAN PESO CLP 156 YUAN RENMINBI CNY"],
			["id" => "157", "code" => "CNX", "name" => "CHINESE RENMIMBI CNH 158 CHINESE RENMINBI CNX"],
			["id" => "170", "code" => "KMF", "name" => "COLOMBIAN PESO COP 174 COMOROS FRANC KMF"],
			["id" => "180", "code" => "CRC", "name" => "ZAIRE ZRZ 188 COSTA RICA COLON CRC"],
			["id" => "191", "code" => "CUP", "name" => "CROATIAN KUNA HRK 192 CUBAN PESO CUP"],
			["id" => "196", "code" => "CSK", "name" => "CYPRUS POUND CYP 200 KORUNA CSK"],
			["id" => "203", "code" => "DKK", "name" => "CZECH KORUNA CZK 208 DANISH KRONE DKK"],
			["id" => "214", "code" => "ECS", "name" => "DOMINICAN PESO DOP 218 SUCRE ECS"],
			["id" => "222", "code" => "GQE", "name" => "EL SALVADOR COLON SVC 226 EKWELE GQE"],
			["id" => "230", "code" => "ERN", "name" => "ETHIOPIAN BIRR ETB 232 ERITREAN NAKTAN ERN"],
			["id" => "233", "code" => "FKP", "name" => "ESTONIAN KROON EEK 238 FALKLAND ISLANDS FKP"],
			["id" => "242", "code" => "DJF", "name" => "FIJI DOLLAR FJD 262 DJIBOUTI FRANC DJF"],
			["id" => "268", "code" => "GEL", "name" => "GEORGIAN LARI GEL"],
			["id" => "270", "code" => "GMD", "name" => "DALASI GMD"],
			["id" => "278", "code" => "GHC", "name" => "MARK DER DDR DDM 288 GHANA CEDI GHC"],
			["id" => "292", "code" => "GTQ", "name" => "GIBRALTAR POUND GIP 320 QUETZAL GTQ"],
			["id" => "324", "code" => "GYD", "name" => "SYLI GNS 328 GUYANA DOLLAR GYD"],
			["id" => "332", "code" => "HNL", "name" => "GOURDE HTG 340 LEMPIRA HNL"],
			["id" => "344", "code" => "HUF", "name" => "HONG KONG DOLLAR HKD 348 FORINT HUF"],
			["id" => "352", "code" => "INR", "name" => "ICELAND KRONA ISK 356 INDIAN RUPEE INR"],
			["id" => "360", "code" => "IRR", "name" => "RUPIAH IDR 364 IRANIAL RIAL IRR"],
			["id" => "365", "code" => "IQD", "name" => "IRANIAN AIRLINE RATE IRA 368 IRAQI DINAR IQD"],
			["id" => "376", "code" => "JMD", "name" => "ISRAEL SHEKEL ILS 388 JAMAICAN DOLLAR JMD"],
			["id" => "392", "code" => "KZT", "name" => "YEN JPY 398 TENGE KZT"],
			["id" => "400", "code" => "KES", "name" => "JORDANIAN DINAR JOD 404 KENYAN SHILLING KES"],
			["id" => "408", "code" => "KRW", "name" => "NORTH KOREAN WON KPW 410 KOREAN WON KRW"],
			["id" => "414", "code" => "KGS", "name" => "KUWAITI DINAR KWD 417 KYRGYZSTAN SON KGS"],
			["id" => "418", "code" => "LBP", "name" => "KIP LAK 422 LEBANESE POUND LBP"],
			["id" => "426", "code" => "LVL", "name" => "LESOTHO LOTI LSM 428 LATVIAN LAT LVL"],
			["id" => "430", "code" => "LYD", "name" => "LIBERIAN DOLLAR LRD 434 LIBYAN DINAR LYD"],
			["id" => "440", "code" => "MOP", "name" => "LITHUANIAN LITAS LTL 446 PATACA MOP"],
			["id" => "450", "code" => "MGF", "name" => "MALAGASY FRANC MGF"],
			["id" => "454", "code" => "MWK", "name" => "MALAWI KWACHA MWK"],
			["id" => "458", "code" => "MVR", "name" => "MALASYAN RINGGIT MYR 462 MALDIVE RUPEE MVR"],
			["id" => "466", "code" => "MTL", "name" => "MALI MLF 470 MALTESE LIRA MTL"],
			["id" => "478", "code" => "MUR", "name" => "OUGUIYA MRO 480 MAURITIUS RUPEE MUR"],
			["id" => "484", "code" => "MNT", "name" => "MEXICAN PESO MXP 496 TUGRIK MNT"],
			["id" => "498", "code" => "MAD", "name" => "MOLDOVIAN LEU MDL 504 MORROCAN DIRHAM MAD"],
			["id" => "508", "code" => "OMR", "name" => "METICAL MZM 512 RIAL OMANI OMR"],
			["id" => "516", "code" => "NPR", "name" => "NAMIBIAN DOLLAR NAD 524 NEPALESE RUPEE NPR"],
			["id" => "532", "code" => "AWG", "name" => "NETHERLANDS ANTILLIA ANG 533 ARUBA AWG"],
			["id" => "536", "code" => "VUV", "name" => "YUGOSLAVIAN NEW DIAN NTZ 548 VANUATU VATU VUV"],
			["id" => "554", "code" => "566", "name" => "NEW ZEALAND DOLLAR NZD 556 NAIRA 566"],
			["id" => "558", "code" => "NGN", "name" => "CORDOBA NIC 566 NAIRA NGN"],
			["id" => "578", "code" => "PCI", "name" => "NORWEGIAN KRONE NOK 582 PACIFIC ISLAND PCI"],
			["id" => "586", "code" => "PAB", "name" => "PAKISTAN RUPEE PKR 590 BALBOA PAB"],
			["id" => "598", "code" => "PYG", "name" => "KINA PGK 600 GUARANI PYG"],
			["id" => "604", "code" => "PHP", "name" => "PERU INTI PEI 608 PHILIPPINE PESO PHP"],
			["id" => "616", "code" => "GUINEA", "name" => "ZLOTY PLZ 624 GUINEA"],
			["id" => "626", "code" => "QAR", "name" => "TIMOR ESCUDO TPE 634 QATARI RIAL QAR"],
			["id" => "642", "code" => "ROL", "name" => "LEU ROL"],
			["id" => "643", "code" => "RUB", "name" => "RUSSIAN ROUBLE RUB"],
			["id" => "646", "code" => "SHP", "name" => "RWANDA FRANC RWF 654 ST.HELENA POUND SHP"],
			["id" => "678", "code" => "SAR", "name" => "DOBRA STD 682 SAUDI RIYAL SAR"],
			["id" => "690", "code" => "SLL", "name" => "SEYCHELLES RUPEE SCR 694 LEONE SLL"],
			["id" => "702", "code" => "SKK", "name" => "SINGAPORE DOLLAR SGD 703 SLOVAK KORUNA SKK"],
			["id" => "704", "code" => "SIT", "name" => "DONG VND 705 SLOVENIAN TOLAR SIT"],
			["id" => "706", "code" => "ZAR", "name" => "SOMALI SHILLING SOS 710 RAND ZAR"],
			["id" => "716", "code" => "YDD", "name" => "ZIMBABWE DOLLAR ZWD 720 YEMENI DINAR YDD"],
			["id" => "728", "code" => "SDP", "name" => "SOUTH SUDANESE POUND SSP 736 SUDANESE POUND SDP"],
			["id" => "737", "code" => "SRG", "name" => "SUDAN AIRLINES SDA 740 SURINAM GUILDER SRG"],
			["id" => "748", "code" => "SEK", "name" => "LILANGENI SZL 752 SWEDISH KRONA SEK"],
			["id" => "756", "code" => "SYP", "name" => "SWISS FRANC CHF 760 SYRIAN POUND SYP"],
			["id" => "762", "code" => "THB", "name" => "TAJIK RUBLE TJR 764 BAHT THB"],
			["id" => "776", "code" => "TTD", "name" => "PA’ANGA TOP 780 TRINIDAD Y TOBAGO DO TTD"],
			["id" => "784", "code" => "TND", "name" => "UAE DIRHAM AED 788 TUNISIAN DINAR TND"],
			["id" => "792", "code" => "PTL", "name" => "TURKISH LIRA TRL 793 PSEUDO TURKISH LIRA PTL"],
			["id" => "795", "code" => "UGS", "name" => "MANAT TMM 800 UGANDA SHILLING UGS"],
			["id" => "804", "code" => "MKD", "name" => "KARBOVANET UAK 807 MACEDONIAN DENAR MKD"],
			["id" => "810", "code" => "RUR", "name" => "RUSSIAN ROUBLE RUR"],
			["id" => "818", "code" => "EGP", "name" => "EGYPTIAN POUND EGP"],
			["id" => "826", "code" => "TZS", "name" => "POUND STERLING GBP 834 TANZANIAN SHILLING TZS"],
			["id" => "840", "code" => "UYP", "name" => "DOLAR U.S.A. USD 858 URUGUAYAN PESO UYP"],
			["id" => "860", "code" => "VEB", "name" => "UZBEKISTAN SUM UZS 862 BOLIVAR VEB"],
			["id" => "882", "code" => "YER", "name" => "TALA WST 886 YEMINI RIAL YER"],
			["id" => "890", "code" => "YUG", "name" => "NEW YUGOSLAVIAN DOLL YUD 891 NEW DINAR YUG"],
			["id" => "894", "code" => "TWD", "name" => "KWACHA ZMK 901 NEW TAIWAN DOLLAR TWD"],
			["id" => "934", "code" => "GHS", "name" => "NEW MANAT TMT 936 GHANA CEDI GHS"],
			["id" => "941", "code" => "MZN", "name" => "DINAR SERBIO RSD 943 MOZAMBIQUE METICAL MZN"],
			["id" => "944", "code" => "RON", "name" => "AZERBAIJANIAN MANAT AZN 946 NEW LEU RON"],
			["id" => "949", "code" => "XAF", "name" => "TURKISH LIRA TRY 950 CFA FRANC BEAC XAF"],
			["id" => "951", "code" => "XOF", "name" => "EAST CARIBBEAN DOLLA XCD 952 CFA FRANC BCEAO XOF"],
			["id" => "953", "code" => "XEU", "name" => "CFP FRANC XPF 954 E.C.U. EUROPEAN CUR XEU"],
			["id" => "967", "code" => "SRD", "name" => "KWACHA ZMW 968 SURINAME DOLLAR SRD"],
			["id" => "969", "code" => "AFN", "name" => "ARIARY MGA 971 AFGHANISTAN AFGHANI AFN"],
			["id" => "972", "code" => "AOA", "name" => "TAJIKISTAN SOMONI TJS 973 KWANZA ANGOLA AOA"],
			["id" => "974", "code" => "BGN", "name" => "BELARUSSIAN RUBLE BYR 975 NEW LEV BGN"],
			["id" => "976", "code" => "BAM", "name" => "FRANCO DEL CONGO CDF 977 BOSNIAN MARKA BAM"],
			["id" => "978", "code" => "EUR", "name" => "EURO EUR"],
			["id" => "980", "code" => "UAH", "name" => "HRYVNIA UAH"],
			["id" => "981", "code" => "PLN", "name" => "GEORGIAN LARI GEL 985 NEW POLISH ZLOTY PLN"],
			["id" => "986", "code" => "ZAL", "name" => "BRAZILIAN REAL BRL 991 RAND FINANCIER ZAL"],
		];

		return $coins;
	}

	/**
	 * Get list languages
	 * 
	 */
	public function get_languages(Request $request)
	{
		return response()->json($this->languages($request));
	}

	/**
	 * Get language
	 * 
	 */
	public function get_language(Request $request)
	{
		return response()->json($this->search_languages($request->code, $request));
	}

	/**
	 * Search languages
	 * 
	 */
	public function search_languages($code, Request $request)
	{
		$languages = $this->languages($request);
		$index = array_search($code, array_column($languages, "code"));

		return $languages[$index];
	}

	/**
	 * List languages
	 * 
	 */
	public function languages(Request $request)
	{
		$languages = [
			["id" => "1", "code" => "ES", "name" => "Español"],
			["id" => "2", "code" => "US", "name" => "English - Ingles"],
			["id" => "3", "code" => "CA", "name" => "Català"],
			["id" => "4", "code" => "FR", "name" => "Français - Frances"],
			["id" => "5", "code" => "DE", "name" => "Deutsch - Aleman"],
			["id" => "6", "code" => "NL", "name" => "Nederlands - Holandes"],
			["id" => "7", "code" => "IT", "name" => "Italiano"],
			["id" => "8", "code" => "SV", "name" => "Svenska - Sueco"],
			["id" => "9", "code" => "PT", "name" => "Português"],
			["id" => "10", "code" => "CA", "name" => "Valencià"],
			["id" => "11", "code" => "PL", "name" => "Polski - Polaco"],
			["id" => "12", "code" => "GL", "name" => "Galego"],
			["id" => "13", "code" => "EU", "name" => "Euskara"],
			["id" => "100", "code" => "BG", "name" => "български език - Bulgaro"],
			["id" => "156", "code" => "CHT", "name" => "Chino"],
			["id" => "191", "code" => "HR", "name" => "Hrvatski - Croata"],
			["id" => "203", "code" => "CS", "name" => "Čeština - Checo"],
			["id" => "208", "code" => "DA", "name" => "Dansk - Danes"],
			["id" => "233", "code" => "ET", "name" => "Eesti keel - Estonio"],
			["id" => "246", "code" => "FI", "name" => "Suomi - Finlandes"],
			["id" => "300", "code" => "EL", "name" => "ελληνικά - Griego"],
			["id" => "348", "code" => "HU", "name" => "Magyar - Hungaro"],
			["id" => "392", "code" => "JA", "name" => "Japonés"],
			["id" => "428", "code" => "LV", "name" => "Latviešu valoda - Leton"],
			["id" => "440", "code" => "LT", "name" => "Lietuvių kalba - Lituano"],
			["id" => "470", "code" => "MT", "name" => "Malti - Maltés"],
			["id" => "642", "code" => "RO", "name" => "Română - Rumano"],
			["id" => "643", "code" => "RU", "name" => "ру́сский язы́ к – Ruso"],
			["id" => "703", "code" => "SK", "name" => "Slovenský jazyk - Eslovaco"],
			["id" => "705", "code" => "SLV", "name" => "Slovenski jezik - Esloveno"],
			["id" => "792", "code" => "TR", "name" => "Türkçe - Turco"],
		];

		return $languages;
	}

}

/**
* NOTA SOBRE LA LICENCIA DE USO DEL SOFTWARE
* 
* El uso de este software está sujeto a las Condiciones de uso de software que
* se incluyen en el paquete en el documento "Aviso Legal.pdf". También puede
* obtener una copia en la siguiente url:
* http://www.redsys.es/wps/portal/redsys/publica/areadeserviciosweb/descargaDeDocumentacionYEjecutables
* 
* Redsys es titular de todos los derechos de propiedad intelectual e industrial
* del software.
* 
* Quedan expresamente prohibidas la reproducción, la distribución y la
* comunicación pública, incluida su modalidad de puesta a disposición con fines
* distintos a los descritos en las Condiciones de uso.
* 
* Redsys se reserva la posibilidad de ejercer las acciones legales que le
* correspondan para hacer valer sus derechos frente a cualquier infracción de
* los derechos de propiedad intelectual y/o industrial.
* 
* Redsys Servicios de Procesamiento, S.L., CIF B85955367
*/
class RedsysAPI
{
    /******  Array de DatosEntrada ******/
    var $vars_pay = array();

	/******  Set parameter ******/
	public function setParameter($key, $value)
   {
		$this->vars_pay[$key] = $value;
	}

	/******  Get parameter ******/
	public function getParameter($key)
   {
		return $this->vars_pay[$key];
	}
    
	//////////////////////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////////////////////
	////////////					FUNCIONES AUXILIARES:							  ////////////
	//////////////////////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////////////////////

	/******  3DES Function  ******/
	function encrypt_3DES($message, $key)
   {
		// Se cifra
		$l = ceil(strlen($message) / 8) * 8;
		return substr(openssl_encrypt($message . str_repeat("\0", $l - strlen($message)), 'des-ede3-cbc', $key, OPENSSL_RAW_DATA, "\0\0\0\0\0\0\0\0"), 0, $l);
	}

	/******  Base64 Functions  ******/
	function base64_url_encode($input)
   {
		return strtr(base64_encode($input), '+/', '-_');
	}

	function encodeBase64($data)
   {
		$data = base64_encode($data);
		return $data;
	}

	function base64_url_decode($input)
   {
		return base64_decode(strtr($input, '-_', '+/'));
	}

	function decodeBase64($data)
   {
		$data = base64_decode($data);
		return $data;
	}

	/******  MAC Function ******/
	function mac256($ent,$key)
   {
		$res = hash_hmac('sha256', $ent, $key, true);//(PHP 5 >= 5.1.2)
		return $res;
	}
    
	//////////////////////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////////////////////
	////////////	   FUNCIONES PARA LA GENERACIÓN DEL FORMULARIO DE PAGO:			  ////////////
	//////////////////////////////////////////////////////////////////////////////////////////////

	/******  Obtener Número de pedido ******/
	function getOrder()
   {
		$numPedido = "";
		if(empty($this->vars_pay['DS_MERCHANT_ORDER'])){
			$numPedido = $this->vars_pay['Ds_Merchant_Order'];
		} else {
			$numPedido = $this->vars_pay['DS_MERCHANT_ORDER'];
		}
		return $numPedido;
	}

	/******  Convertir Array en Objeto JSON ******/
	function arrayToJson()
   {
		$json = json_encode($this->vars_pay); //(PHP 5 >= 5.2.0)
		return $json;
	}

	function createMerchantParameters()
   {
		// Se transforma el array de datos en un objeto Json
		$json = $this->arrayToJson();
		// Se codifican los datos Base64
		return $this->encodeBase64($json);
	}

	function createMerchantSignature($key)
   {
		// Se decodifica la clave Base64
		$key = $this->decodeBase64($key);
		// Se genera el parámetro Ds_MerchantParameters
		$ent = $this->createMerchantParameters();
		// Se diversifica la clave con el Número de Pedido
		$key = $this->encrypt_3DES($this->getOrder(), $key);
		// MAC256 del parámetro Ds_MerchantParameters
		$res = $this->mac256($ent, $key);
		// Se codifican los datos Base64
		return $this->encodeBase64($res);
	}

	//////////////////////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////////////////////
	//////////// FUNCIONES PARA LA RECEPCIÓN DE DATOS DE PAGO (Notif, URLOK y URLKO): ////////////
	//////////////////////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////////////////////

	/******  Obtener Número de pedido ******/
	function getOrderNotif()
   {
		$numPedido = "";
		if(empty($this->vars_pay['Ds_Order'])){
			$numPedido = $this->vars_pay['DS_ORDER'];
		} else {
			$numPedido = $this->vars_pay['Ds_Order'];
		}
		return $numPedido;
	}

	function getOrderNotifSOAP($datos)
   {
		$posPedidoIni = strrpos($datos, "<Ds_Order>");
		$tamPedidoIni = strlen("<Ds_Order>");
		$posPedidoFin = strrpos($datos, "</Ds_Order>");
		return substr($datos,$posPedidoIni + $tamPedidoIni,$posPedidoFin - ($posPedidoIni + $tamPedidoIni));
	}

	function getRequestNotifSOAP($datos)
   {
		$posReqIni = strrpos($datos, "<Request");
		$posReqFin = strrpos($datos, "</Request>");
		$tamReqFin = strlen("</Request>");
		return substr($datos,$posReqIni,($posReqFin + $tamReqFin) - $posReqIni);
	}

	function getResponseNotifSOAP($datos)
   {
		$posReqIni = strrpos($datos, "<Response");
		$posReqFin = strrpos($datos, "</Response>");
		$tamReqFin = strlen("</Response>");
		return substr($datos,$posReqIni,($posReqFin + $tamReqFin) - $posReqIni);
	}

	/******  Convertir String en Array ******/
	function stringToArray($datosDecod)
    {
		$this->vars_pay = json_decode($datosDecod, true); //(PHP 5 >= 5.2.0)
	}

	function decodeMerchantParameters($datos)
   {
		// Se decodifican los datos Base64
		$decodec = $this->base64_url_decode($datos);
		// Los datos decodificados se pasan al array de datos
		$this->stringToArray($decodec);
		return $decodec;	
	}

	function createMerchantSignatureNotif($key, $datos)
   {
		// Se decodifica la clave Base64
		$key = $this->decodeBase64($key);
		// Se decodifican los datos Base64
		$decodec = $this->base64_url_decode($datos);
		// Los datos decodificados se pasan al array de datos
		$this->stringToArray($decodec);
		// Se diversifica la clave con el Número de Pedido
		$key = $this->encrypt_3DES($this->getOrderNotif(), $key);
		// MAC256 del parámetro Ds_Parameters que envía Redsys
		$res = $this->mac256($datos, $key);
		// Se codifican los datos Base64
		return $this->base64_url_encode($res);	
	}

	/******  Notificaciones SOAP ENTRADA ******/
	function createMerchantSignatureNotifSOAPRequest($key, $datos)
   {
		// Se decodifica la clave Base64
		$key = $this->decodeBase64($key);
		// Se obtienen los datos del Request
		$datos = $this->getRequestNotifSOAP($datos);
		// Se diversifica la clave con el Número de Pedido
		$key = $this->encrypt_3DES($this->getOrderNotifSOAP($datos), $key);
		// MAC256 del parámetro Ds_Parameters que envía Redsys
		$res = $this->mac256($datos, $key);
		// Se codifican los datos Base64
		return $this->encodeBase64($res);	
	}

	/******  Notificaciones SOAP SALIDA ******/
	function createMerchantSignatureNotifSOAPResponse($key, $datos, $numPedido)
   {
		// Se decodifica la clave Base64
		$key = $this->decodeBase64($key);
		// Se obtienen los datos del Request
		$datos = $this->getResponseNotifSOAP($datos);
		// Se diversifica la clave con el Número de Pedido
		$key = $this->encrypt_3DES($numPedido, $key);
		// MAC256 del parámetro Ds_Parameters que envía Redsys
		$res = $this->mac256($datos, $key);
		// Se codifican los datos Base64
		return $this->encodeBase64($res);	
   }

}
