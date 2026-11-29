<?php
if (!defined('ABSPATH')) { exit; }

add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group([
        'key' => 'group_ht_property',
        'title' => 'Property Details',
        'fields' => [
            ['key'=>'field_ht_featured','label'=>'Featured Listing','name'=>'featured','type'=>'true_false','ui'=>1,'message'=>'Mark as featured'],
            ['key'=>'field_ht_verified','label'=>'Verified Listing','name'=>'verified','type'=>'true_false','ui'=>1,'message'=>'Mark as verified'],

            ['key'=>'field_ht_developer','label'=>'Developer Name','name'=>'developer_name','type'=>'text','required'=>1,'instructions'=>'Shown on property cards and detail pages.'],
            ['key'=>'field_ht_location','label'=>'Location','name'=>'location','type'=>'text','required'=>1,'instructions'=>'Plain text location, e.g. "Andheri West, Mumbai". Also pick the City taxonomy below.'],
            ['key'=>'field_ht_type_of_property','label'=>'Type of Property','name'=>'type_of_property','type'=>'select','choices'=>['Residential'=>'Residential','Commercial'=>'Commercial','Luxury'=>'Luxury','Villa'=>'Villa'],'ui'=>1,'default_value'=>'Residential'],

            ['key'=>'field_ht_price','label'=>'Price','name'=>'price','type'=>'number','required'=>0],
            ['key'=>'field_ht_price_display','label'=>'Price Display','name'=>'price_display','type'=>'text','instructions'=>'e.g. ₹75 Lac, ₹1.2 Cr, ₹25,000/mo'],
            ['key'=>'field_ht_price_per_sqft','label'=>'Price per sq ft','name'=>'price_per_sqft','type'=>'text'],
            ['key'=>'field_ht_negotiable','label'=>'Price Negotiable','name'=>'negotiable','type'=>'select','choices'=>['Yes'=>'Yes','No'=>'No'],'ui'=>1],
            ['key'=>'field_ht_maintenance','label'=>'Maintenance Charges','name'=>'maintenance','type'=>'text'],

            ['key'=>'field_ht_bhk_details','label'=>'BHK Details','name'=>'bhk_details','type'=>'repeater','layout'=>'table','button_label'=>'Add BHK','sub_fields'=>[
                ['key'=>'field_ht_bhk','label'=>'BHK','name'=>'bhk','type'=>'text','required'=>1],
                ['key'=>'field_ht_price_range','label'=>'Price Range','name'=>'price_range','type'=>'text','required'=>1],
                ['key'=>'field_ht_bhk_carpet_area','label'=>'Carpet Area','name'=>'carpet_area','type'=>'text','required'=>1],
            ]],

            ['key'=>'field_ht_bedrooms','label'=>'Bedrooms / BHK','name'=>'bedrooms','type'=>'number'],
            ['key'=>'field_ht_bathrooms','label'=>'Bathrooms','name'=>'bathrooms','type'=>'number'],
            ['key'=>'field_ht_balconies','label'=>'Balconies','name'=>'balconies','type'=>'number'],
            ['key'=>'field_ht_carpet_area','label'=>'Carpet Area','name'=>'carpet_area','type'=>'text'],
            ['key'=>'field_ht_builtup_area','label'=>'Built-up Area','name'=>'builtup_area','type'=>'text'],
            ['key'=>'field_ht_floor','label'=>'Floor','name'=>'floor','type'=>'text'],
            ['key'=>'field_ht_total_floors','label'=>'Total Floors','name'=>'total_floors','type'=>'text'],
            ['key'=>'field_ht_property_age','label'=>'Property Age','name'=>'property_age','type'=>'text'],
            ['key'=>'field_ht_parking','label'=>'Parking','name'=>'parking','type'=>'text'],
            ['key'=>'field_ht_address','label'=>'Full Address','name'=>'address','type'=>'textarea','rows'=>3],
            ['key'=>'field_ht_map','label'=>'Google Maps Embed URL','name'=>'map_embed_url','type'=>'url','instructions'=>'Paste a Google Maps embed URL (optional).'],

            ['key'=>'field_ht_gallery','label'=>'Property Gallery','name'=>'gallery','type'=>'gallery','return_format'=>'array','preview_size'=>'medium'],
            ['key'=>'field_ht_developer_logo','label'=>'Developer Logo Image','name'=>'developer_logo','type'=>'image','return_format'=>'id','preview_size'=>'medium'],
            ['key'=>'field_ht_developer_landing','label'=>'Developer Landing Image','name'=>'developer_landing_image','type'=>'image','return_format'=>'id','preview_size'=>'medium'],
            ['key'=>'field_ht_complete_costing','label'=>'Complete Costing Image','name'=>'complete_costing_image','type'=>'image','return_format'=>'id','preview_size'=>'medium'],
            ['key'=>'field_ht_master_plan','label'=>'Master Plan Image','name'=>'master_plan_image','type'=>'image','return_format'=>'id','preview_size'=>'medium'],
            ['key'=>'field_ht_floor_plan_1','label'=>'Floor Plan Image 1','name'=>'floor_plan_image1','type'=>'image','return_format'=>'id','preview_size'=>'medium'],
            ['key'=>'field_ht_floor_plan_2','label'=>'Floor Plan Image 2','name'=>'floor_plan_image2','type'=>'image','return_format'=>'id','preview_size'=>'medium'],
            ['key'=>'field_ht_floor_plan_3','label'=>'Floor Plan Image 3','name'=>'floor_plan_image3','type'=>'image','return_format'=>'id','preview_size'=>'medium'],

            ['key'=>'field_ht_amenities','label'=>'Amenities','name'=>'amenities','type'=>'checkbox','choices'=>[
                'Lift'=>'Lift','Parking'=>'Parking','Power Backup'=>'Power Backup','Security'=>'Security','Gym'=>'Gym','Swimming Pool'=>'Swimming Pool','Garden'=>'Garden','Clubhouse'=>'Clubhouse','CCTV'=>'CCTV','Children Play Area'=>'Children Play Area','Gas Pipeline'=>'Gas Pipeline','Rainwater Harvesting'=>'Rainwater Harvesting',
                'Cricket Stadium'=>'Cricket Stadium','Football Stadium'=>'Football Stadium','Mall'=>'Mall','Metro'=>'Metro','Railway Station'=>'Railway Station','Airport'=>'Airport'
            ],'layout'=>'horizontal'],

            ['key'=>'field_ht_rera','label'=>'RERA Registration Number','name'=>'rera_number','type'=>'text'],
            ['key'=>'field_ht_project_info','label'=>'Project / Society Information','name'=>'project_info','type'=>'textarea','rows'=>4],
            ['key'=>'field_ht_description2','label'=>'Description 2','name'=>'description2','type'=>'textarea','rows'=>6,'instructions'=>'Appended to the main content on save (same as the old website).'],
            ['key'=>'field_ht_seo_description','label'=>'SEO Description','name'=>'seo_description','type'=>'textarea','rows'=>4],
            ['key'=>'field_ht_seo_keywords','label'=>'SEO Keywords','name'=>'seo_keywords','type'=>'textarea','rows'=>2],

            ['key'=>'field_ht_contact_name','label'=>'Contact Name','name'=>'contact_name','type'=>'text'],
            ['key'=>'field_ht_contact_phone','label'=>'Contact Phone','name'=>'contact_phone','type'=>'text'],
            ['key'=>'field_ht_contact_email','label'=>'Contact Email','name'=>'contact_email','type'=>'email'],
            ['key'=>'field_ht_contact_type','label'=>'Contact Type','name'=>'contact_type','type'=>'select','choices'=>['Owner'=>'Owner','Agent'=>'Agent','Builder'=>'Builder'],'ui'=>1],
            ['key'=>'field_ht_whatsapp','label'=>'WhatsApp Number','name'=>'whatsapp_number','type'=>'text','instructions'=>'Digits with country code, e.g. 919876543210'],
            ['key'=>'field_ht_brochure','label'=>'Brochure / Floor Plan URL','name'=>'brochure_url','type'=>'url'],
        ],
        'location' => [[['param'=>'post_type','operator'=>'==','value'=>'property']]],
        'show_in_rest' => 1,
        'active' => true,
    ]);
});
