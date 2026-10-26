/**
 * Used in Image Hotspots
 * To set Hotspot Repeater title
 */
 function ndxstudioGetHotspotType( type ) {
	return ElementorConfig.ndxstudioHotspots[type];
}

/**
 * Used to get social icon name for Team Member Widget
 */
function ndxstudioGetSocialIconName( $obj ) {
	return ElementorConfig.ndxstudioTeamSocial[$obj.name];
}

/**
 * Used to get repeater content title
 */
function ndxstudioGetRepeaterContentTitle( $obj ) {
	return ElementorConfig[$obj.module][$obj.element_value];
}

/**
 * Used to get pricing table items
 */
function ndxstudioGetPricingTableItems( $obj ) {
	return ElementorConfig.ndxstudioPricingTableItems[$obj.element_value];
}

/**
 * Used to get header items
 */
function ndxstudioGetHeaderItems( $obj ) {
	return ElementorConfig.ndxstudioHeaderItems[$obj.element_value];
}