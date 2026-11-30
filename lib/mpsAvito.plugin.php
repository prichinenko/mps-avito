<?php

/**
 * Registers the Avito integration and its Webasyst hooks.
 */
class mpsAvitoPlugin extends mpsPlugin
{
    /**
     * Return shipment models supported for order filtering.
     */
    public static function getOrderDeliveryDetail(string $model, array $params): string
    {
        $label = match (strtolower((string)($params['delivery_subgroup'] ?? $model))) {
            'pvz'=>_wd('mps_avito', 'Pickup point'),
            'dbs'=>_wd('mps_avito', 'Seller partner pickup point'),
            'rdbs'=>_wd('mps_avito', 'Seller courier'),
            'courier'=>_wd('mps_avito', 'Yandex courier'),
            'cnc'=>_wd('mps_avito', 'In-store pickup'),
            'postamat'=>_wd('mps_avito', 'Parcel locker'),
            'cdbs'=>_wd('mps_avito', 'Seller partner courier'),
            default=>'',
        };
        return implode(' · ', array_filter([$label, trim((string)($params['shipping_name'] ?? ''), '" ')]));
    }

    public static function getOrderDeliveryModels(): array
    {
        return ['pvz','dbs','rdbs','courier','cnc','postamat','cdbs'];
    }

    /**
     * Return supported marketplace order statuses and their labels.
     */
    public static function getOrderStates(): array
    {
        return array_map(static fn ($label) => ['label'=>_wd('mps_avito',$label)], [
            'on_confirmation'=>'Awaiting confirmation','ready_to_ship'=>'Ready to ship','in_transit'=>'In transit',
            'canceled'=>'Cancelled','delivered'=>'Delivered','on_return'=>'On return','in_dispute'=>'Disputed','closed'=>'Closed',
        ]);
    }
}
