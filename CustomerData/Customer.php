<?php
namespace Gopersonal\Magento\CustomerData;

use Magento\Customer\CustomerData\SectionSourceInterface;
use Magento\Customer\Helper\Session\CurrentCustomer;

/**
 * Seccion privada "gopersonal" de customer-data: id y email del cliente logueado.
 *
 * Magento la guarda en localStorage y solo la vuelve a pedir cuando cambia la sesion
 * (login, logout, edicion de cuenta), junto con el resto de las secciones. Reemplaza la
 * llamada a /gopersonal/api/gettoken que console_log.phtml hacia en cada pagina.
 */
class Customer implements SectionSourceInterface
{
    /**
     * @var CurrentCustomer
     */
    private $currentCustomer;

    public function __construct(CurrentCustomer $currentCustomer)
    {
        $this->currentCustomer = $currentCustomer;
    }

    /**
     * @return array
     */
    public function getSectionData()
    {
        if (!$this->currentCustomer->getCustomerId()) {
            return [];
        }

        $customer = $this->currentCustomer->getCustomer();

        return [
            'customer_id' => (string) $customer->getId(),
            'customer_email' => (string) $customer->getEmail(),
        ];
    }
}
