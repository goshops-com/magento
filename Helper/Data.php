<?php

namespace Gopersonal\Magento\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Request\Http;
use Psr\Log\LoggerInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\HTTP\ClientInterface;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    protected $request;
    protected $logger;
    protected $requestId;
    protected $scopeConfig;
    protected $httpClient;
    protected $cookieManager;

    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        Http $request,
        LoggerInterface $logger,
        ScopeConfigInterface $scopeConfig,
        ClientInterface $httpClient,
        CookieManagerInterface $cookieManager
    ) {
        $this->request = $request;
        $this->logger = $logger;
        $this->requestId = uniqid();  // Generate a unique request ID
        $this->scopeConfig = $scopeConfig;
        $this->httpClient = $httpClient;
        $this->cookieManager = $cookieManager;
        parent::__construct($context);
    }

    /**
     * IDs de producto del request, siempre como enteros.
     *
     * product_ids puede venir directo de la URL y termina en expresiones SQL (ORDER BY FIELD),
     * asi que se descarta todo lo que no sea exactamente un entero. Se aceptan strings porque
     * la busqueda nativa devuelve los IDs como string, y -1 porque es el marcador de "sin resultados".
     *
     * @return int[]|null null si no hay product_ids en el request; [-1] si ninguno es valido
     */
    public function getProductsIds($flag = null)
    {
        $productIds = $this->request->getParam('product_ids');
        if ($productIds === null) {
            return null;
        }

        if (!is_array($productIds)) {
            $productIds = explode(',', (string) $productIds);
        }

        $ids = [];
        foreach ($productIds as $productId) {
            // is_scalar: product_ids[][]=x llega como array anidado
            if (is_scalar($productId) && preg_match('/^-?[0-9]{1,10}$/D', (string) $productId)) {
                $ids[] = (int) $productId;
            }
        }

        return empty($ids) ? [-1] : $ids;
    }
}
