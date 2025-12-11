<?php
/**
 * @author    Trellis Team
 * @copyright Copyright © 2024 Trellis (https://trellis.co)
 */

declare(strict_types=1);

namespace Trellis\RequestQuote\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Trellis\RequestQuote\Model\Config\Form;

class RequestQuote implements ArgumentInterface
{
    private Form $formConfiguration;

    /**
     * @param Form $formConfiguration
     */
    public function __construct(
        Form $formConfiguration
    ) {
        $this->formConfiguration = $formConfiguration;
    }

    /**
     * @return bool
     */
    public function isRequestQuoteEnabled(): bool
    {
        return $this->formConfiguration->formEnabled();
    }
}
