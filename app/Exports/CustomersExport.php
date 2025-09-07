<?php

namespace App\Exports;

use App\Models\Leads;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

// class CustomersExport implements FromCollection, WithHeadings
// {
//     /**
//      * Fetch data to export.
//      */
//     public function collection()
//     {
//         return Leads::all()->map(function ($customer) {
//             return [
//                 'contact_email' => $customer->email_address ?? '',
//                 'first_name' => $customer->customer_name ?? '',
//                 'last_name' => '',
//                 'company_name' => $customer->company_name ?? '',
//                 'phone' => $customer->phone_number ?? '',
//                 'address' => $customer->street_address ?? '',
//                 'city' => '',
//                 'state' => '',
//                 'zip_code' => $customer->zip_code ?? '',
//                 'country' => '',
//                 'website_address' => '',
//                 'added_time' => $customer->created_at->format('Y-m-d H:i:s') ?? '',
//                 'modified_time' => $customer->updated_at->format('Y-m-d H:i:s') ?? '',
//                 'note' => '',
//                 'title' => '',
//                 'job_title' => '',
//                 'secondary_email_address' => '',
//                 'mobile' => $customer->phone_number ?? '',
//                 'x_handle' => '',
//                 'facebook_handle' => '',
//                 'linkedin_handle' => '',
//                 'contact_score' => '',
//                 'contact_source' => '',
//                 'is_converted' => '',
//                 'industry' => '',
//                 'rating' => '',
//                 'account_type' => '',
//                 'account_name' => '',
//                 'annual_revenue' => '',
//                 'number_of_employees' => '',
//                 'sic_code' => '',
//                 'website_address_crm' => '',
//                 'account_owner' => '',
//                 'sign_height' => $customer->height ?? '',
//                 'sign_width' => $customer->width ?? '',
//                 'visibility' => $customer->visibility ?? '',
//                 'resolution' => $customer->pixel_pitch ?? '',
//                 'installation' => $customer->installation ?? '',
//                 'structure' => $customer->existing_structure ?? '',
//                 'light_box' => $customer->backlit ?? '',
//                 'light_box_height' => $customer->lightbox_height ?? '',
//                 'light_box_width' => $customer->lightbox_width ?? '',
//                 'price_quoted' => $customer->price ?? '',
//                 'date_added' => '',
//                 'opt_in' => 'FALSE',
//                 'subscribed_topics' => 'Byos_General Get quote',
//                 'confirmed_time' => '',
//                 'agreed_to_privacy_policy' => 'FALSE',
//                 'opt_in_type' => 'None',
//             ];
//         });
//     }

//     /**
//      * Define the column headings for the export file.
//      */
//     public function headings(): array
//     {
//         return [
//             'Contact Email',
//             'First Name',
//             'Last Name',
//             'Company Name',
//             'Phone',
//             'Address',
//             'City',
//             'State',
//             'Zip Code',
//             'Country',
//             'Website Address',
//             'Added Time',
//             'Modified Time',
//             'Note',
//             'Title',
//             'Job Title',
//             'Secondary Email Address',
//             'Mobile',
//             'X Handle',
//             'Facebook Handle',
//             'Linkedin Handle',
//             'Contact Score',
//             'Contact Source',
//             'Is Converted',
//             'Industry (Zoho CRM)',
//             'Rating',
//             'Account Type',
//             'Account Name (Zoho CRM)',
//             'Annual Revenue',
//             'Number of Employees',
//             'SIC Code',
//             'Website Address (Zoho CRM)',
//             'Account Owner',
//             'Sign Height',
//             'Sign Width',
//             'Visibility',
//             'Resolution',
//             'Installation',
//             'Structure',
//             'Light Box',
//             'Light Box Height',
//             'Light Box Width',
//             'Price Quoted',
//             'Date Added',
//             'Opt-in',
//             'Subscribed Topics',
//             'Confirmed Time',
//             'Agreed to Privacy Policy and Terms',
//             'Opt-in Type',
//         ];
//     }
// }

class CustomersExport implements FromCollection, WithHeadings
{
    /**
     * Fetch data to export.
     */
    public function collection()
    {
        return Leads::all()->map(function ($customer) {
            return [
                'contact_email' => $customer->email_address ?? '',
                'first_name' => $customer->customer_name ?? '',
                'last_name' => '',
                'company_name' => $customer->company_name ?? '',
                'phone' => $customer->phone_number ?? '',
                'address' => $customer->street_address ?? '',
                'city' => '',
                'state' => '',
                'zip_code' => $customer->zip_code ?? '',
                'country' => '',
                'website_address' => '',
                'added_time' => $customer->created_at->format('Y-m-d H:i:s') ?? '',
                'modified_time' => $customer->updated_at->format('Y-m-d H:i:s') ?? '',
                'note' => '',
                'title' => '',
                'job_title' => '',
                'secondary_email_address' => '',
                'mobile' => $customer->phone_number ?? '',
                'x_handle' => '',
                'facebook_handle' => '',
                'linkedin_handle' => '',
                'contact_score' => '',
                'contact_source' => '',
                'is_converted' => '',
                'industry' => '',
                'rating' => '',
                'account_type' => '',
                'account_name' => '',
                'annual_revenue' => '',
                'number_of_employees' => '',
                'sic_code' => '',
                'website_address_crm' => '',
                'account_owner' => '',
                'sign_height' => $customer->height ?? '',
                'sign_width' => $customer->width ?? '',
                'visibility' => $customer->visibility ?? '',
                'resolution' => $customer->pixel_pitch ?? '',
                'installation' => $customer->installation ?? '',
                'structure' => $customer->existing_structure ?? '',
                'light_box' => $customer->backlit ?? '',
                'light_box_height' => $customer->lightbox_height ?? '',
                'light_box_width' => $customer->lightbox_width ?? '',
                'price_quoted' => $customer->price ?? '',
                'date_added' => '',
                'opt_in' => 'FALSE',
                'subscribed_topics' => 'Byos_General Get quote',
                'confirmed_time' => '',
                'agreed_to_privacy_policy' => 'FALSE',
                'opt_in_type' => 'None',
            ];
        });
    }

    /**
     * Define the column headings for the export file.
     */
    public function headings(): array
    {
        return [
            'Contact Email',
            'First Name',
            'Last Name',
            'Company Name',
            'Phone',
            'Address',
            'City',
            'State',
            'Zip Code',
            'Country',
            'Added Time',
            'Note',
            'Sign Height',
            'Sign Width',
            'Visibility',
            'Resolution',
            'Installation',
            'Structure',
            'Light Box',
            'Light Box Height',
            'Light Box Width',
            'Price Quoted',
            'Date Added'
        ];
    }
}
