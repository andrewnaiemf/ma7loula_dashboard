<x-tomato-admin-container label="{{__('Import Products from CSV')}}">
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div class="w-full">
                <x-splade-form action="{{ route('admin.products.import') }}" method="post" :default="['redirect' => true]" class="space-y-4" enctype="multipart/form-data">
                    <div class="p-4 mb-4 text-sm bg-primary-50 border border-primary-200 text-primary-600 rounded">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            <div>
                                <p class="font-medium">{{__('Import Instructions')}}</p>
                                <p class="mt-1">{{__('Your file should have the following columns:')}}</p>
                                <p class="mt-1 text-xs font-mono">Name, Category, Brand, Vendor, Price, Price before discount, Stock, Status, Description</p>
                                <p class="mt-1">{{__('You can upload CSV, Excel, or other spreadsheet file formats.')}}</p>
                                <p class="mt-1">{{__('Download a sample template:')}}</p>
                                <a href="{{ asset('samples/product_import_template.csv') }}" class="text-primary-700 underline" download>{{__('Sample Template')}}</a>
                            </div>
                        </div>
                    </div>
                    <x-splade-file filepond name="csv" label="{{__('Upload File')}}" required />
                    <div class="flex justify-start gap-2 pt-3">
                        <x-tomato-admin-submit label="{{__('Import Products')}}" :spinner="true"/>
                        <x-tomato-admin-button secondary :href="route('admin.products.index')" label="{{__('Cancel')}}"/>
                    </div>
                </x-splade-form>
            </div>
        </div>
    </div>
</x-tomato-admin-container>
