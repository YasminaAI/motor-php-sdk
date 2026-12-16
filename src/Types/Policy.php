<?php

namespace Yasminaai\Types;

use Yasminaai\Core\Json\JsonSerializableType;
use Yasminaai\Core\Json\JsonProperty;
use DateTime;
use Yasminaai\Core\Types\Date;

/**
 * A motor policy. The same object is returned by Issue policy and Show policy, and is what the webhooks carry.
 */
class Policy extends JsonSerializableType
{
    /**
     * @var ?int $id The Yasmina policy id. Quote it in support requests.
     */
    #[JsonProperty('id')]
    public ?int $id;

    /**
     * @var ?int $status 0 awaiting payment, 1 issued, 2 cancelled. It becomes 1 once payment has cleared and the insurer has issued the policy.
     */
    #[JsonProperty('status')]
    public ?int $status;

    /**
     * @var ?float $price What the customer paid, in SAR, including VAT.
     */
    #[JsonProperty('price')]
    public ?float $price;

    /**
     * @var ?int $productId Always 6 for comprehensive motor.
     */
    #[JsonProperty('product_id')]
    public ?int $productId;

    /**
     * @var ?string $providerPolicyId The insurer's own policy number, set when the policy is issued. Treat it as free text: insurers use their own formats, and many are not numeric.
     */
    #[JsonProperty('provider_policy_id')]
    public ?string $providerPolicyId;

    /**
     * @var ?string $providerPolicy Storage key of the policy document. Use policy_url to download it.
     */
    #[JsonProperty('provider_policy')]
    public ?string $providerPolicy;

    /**
     * @var ?string $policyUrl Link to the policy document. Download the file rather than storing the link, and do not hardcode the host.
     */
    #[JsonProperty('policy_url')]
    public ?string $policyUrl;

    /**
     * @var ?string $invoiceUrl Link to the invoice, on the same terms as policy_url.
     */
    #[JsonProperty('invoice_url')]
    public ?string $invoiceUrl;

    /**
     * @var ?string $paymentLink Where the customer pays. Already used by the time the policy is issued.
     */
    #[JsonProperty('payment_link')]
    public ?string $paymentLink;

    /**
     * @var ?string $redirectUrl Where the customer is sent after paying, if you supplied one.
     */
    #[JsonProperty('redirect_url')]
    public ?string $redirectUrl;

    /**
     * @var ?DateTime $startDate First day of cover.
     */
    #[JsonProperty('start_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $startDate;

    /**
     * @var ?DateTime $expirationDate Last day of cover.
     */
    #[JsonProperty('expiration_date'), Date(Date::TYPE_DATE)]
    public ?DateTime $expirationDate;

    /**
     * @var ?DateTime $createdAt When the policy was created, before payment.
     */
    #[JsonProperty('created_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $createdAt;

    /**
     * @var ?DateTime $purchasedAt When payment cleared. Null until the customer has paid.
     */
    #[JsonProperty('purchased_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $purchasedAt;

    /**
     * @var ?DateTime $uploadedAt When the policy document was attached. For issued policies this is the closest available issue timestamp.
     */
    #[JsonProperty('uploaded_at'), Date(Date::TYPE_DATETIME)]
    public ?DateTime $uploadedAt;

    /**
     * @var ?PolicyMetaData $metaData The details the policy was issued on.
     */
    #[JsonProperty('meta_data')]
    public ?PolicyMetaData $metaData;

    /**
     * @param array{
     *   id?: ?int,
     *   status?: ?int,
     *   price?: ?float,
     *   productId?: ?int,
     *   providerPolicyId?: ?string,
     *   providerPolicy?: ?string,
     *   policyUrl?: ?string,
     *   invoiceUrl?: ?string,
     *   paymentLink?: ?string,
     *   redirectUrl?: ?string,
     *   startDate?: ?DateTime,
     *   expirationDate?: ?DateTime,
     *   createdAt?: ?DateTime,
     *   purchasedAt?: ?DateTime,
     *   uploadedAt?: ?DateTime,
     *   metaData?: ?PolicyMetaData,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->id = $values['id'] ?? null;
        $this->status = $values['status'] ?? null;
        $this->price = $values['price'] ?? null;
        $this->productId = $values['productId'] ?? null;
        $this->providerPolicyId = $values['providerPolicyId'] ?? null;
        $this->providerPolicy = $values['providerPolicy'] ?? null;
        $this->policyUrl = $values['policyUrl'] ?? null;
        $this->invoiceUrl = $values['invoiceUrl'] ?? null;
        $this->paymentLink = $values['paymentLink'] ?? null;
        $this->redirectUrl = $values['redirectUrl'] ?? null;
        $this->startDate = $values['startDate'] ?? null;
        $this->expirationDate = $values['expirationDate'] ?? null;
        $this->createdAt = $values['createdAt'] ?? null;
        $this->purchasedAt = $values['purchasedAt'] ?? null;
        $this->uploadedAt = $values['uploadedAt'] ?? null;
        $this->metaData = $values['metaData'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
