<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShippingCompany;
use App\Models\ParcelMachine;
use App\Models\Country;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /**
     * Get shipping companies that support a specific country
     */
    public function getShippingCompaniesByCountry(Request $request)
    {
        $countryId = $request->input('country_id');
        
        if (!$countryId) {
            return response()->json(['error' => 'Country ID is required'], 400);
        }

        $country = Country::find($countryId);
        if (!$country) {
            return response()->json(['error' => 'Country not found'], 404);
        }

        $shippingCompanies = $country->shippingCompanies()
            ->where('is_active', true)
            ->ordered()
            ->with(['packageSizes', 'countries'])
            ->get();

        return response()->json([
            'shipping_companies' => $shippingCompanies
        ]);
    }

    /**
     * Get parcel machines for a specific shipping company and country
     */
    public function getParcelMachines(Request $request)
    {
        $shippingCompanyId = $request->input('shipping_company_id');
        $countryId = $request->input('country_id');
        $search = $request->input('search');
        $city = $request->input('city');

        if (!$shippingCompanyId || !$countryId) {
            return response()->json(['error' => 'Shipping company ID and country ID are required'], 400);
        }

        $query = ParcelMachine::query()
            ->where('shipping_company_id', $shippingCompanyId)
            ->where('country_id', $countryId)
            ->where('is_active', true)
            ->with(['shippingCompany', 'country']);

        // Apply search filter
        if ($search) {
            $query->search($search);
        }

        // Apply city filter
        if ($city) {
            $query->where('city', 'like', "%{$city}%");
        }

        $parcelMachines = $query->orderBy('city')
            ->orderBy('name')
            ->get();

        // Group by city for easier navigation
        $groupedMachines = $parcelMachines->groupBy('city');

        return response()->json([
            'parcel_machines' => $parcelMachines,
            'grouped_by_city' => $groupedMachines,
            'cities' => $parcelMachines->pluck('city')->unique()->values()
        ]);
    }

    /**
     * Get all countries with their shipping companies
     */
    public function getCountriesWithShippingCompanies()
    {
        $countries = Country::where('is_active', true)
            ->with(['shippingCompanies' => function ($query) {
                $query->where('is_active', true)->ordered();
            }])
            ->get();

        return response()->json([
            'countries' => $countries
        ]);
    }

    /**
     * Get package sizes for a shipping company
     */
    public function getPackageSizes(Request $request)
    {
        $shippingCompanyId = $request->input('shipping_company_id');
        
        if (!$shippingCompanyId) {
            return response()->json(['error' => 'Shipping company ID is required'], 400);
        }

        $shippingCompany = ShippingCompany::find($shippingCompanyId);
        if (!$shippingCompany) {
            return response()->json(['error' => 'Shipping company not found'], 404);
        }

        $packageSizes = $shippingCompany->packageSizes;

        return response()->json([
            'package_sizes' => $packageSizes
        ]);
    }

    /**
     * Get active countries for dropdowns
     */
    public function getActiveCountries()
    {
        $countries = Country::active()
            ->orderBy('name')
            ->get()
            ->map(function ($country) {
                return [
                    'value' => $country->id,
                    'label' => $country->name,
                    'flag_path' => $country->flag_path,
                ];
            });

        return response()->json([
            'countries' => $countries
        ]);
    }
}