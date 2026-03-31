<x-tomato-admin-container label=" {{__('Setting')}}">

    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <x-splade-toggle>
                    
        <template v-if="!toggled">


          <x-splade-form class="flex flex-col space-y-4" action="{{route('admin.setting.store')}}" method="post"  :default="$model">
   

        <x-splade-select name="repaire_installation_service" placeholder="{{__('Repair and Installation Service')}}" :label="__('Repair and Installation Service')">
            <option value="1" >{{ __('Show') }}</option>
            <option value="0">{{ __('Hide') }}</option>
        </x-splade-select>
        <x-splade-input :label="__('Tax Percentage')" name="tax_percentage" type="number"  :placeholder="__('Tax Percentage')" />
        <x-splade-input :label="__('Price Per Kilo')" name="price_per_kilo" type="number" step="0.01"  :placeholder="__('Price Per Kilo')" />


        <x-tomato-admin-rich
            id="about_us"
            name="about_us"
            label="about us" 
            
        />



        <x-tomato-admin-rich
            id="privacy_policy"
            name="privacy_policy"
            label="privacy policy"
            
        />


        <x-tomato-admin-rich
            id="terms_and_conditions"
            name="terms_and_conditions"
            label="terms and conditions"
            
        />
        <hr>

        <div class="qa-wrapper">
            @for($i = 1; $i <= 10; $i++)
                @php
                    $show = !empty($model->{'question'.$i}) || !empty($model->{'answer'.$i});
                @endphp
                <div class="qa-pair" style="display: {{ $show ? 'flex' : 'none' }}; justify-content: space-between;">
                    <x-tomato-admin-rich
                        id="question{{ $i }}"
                        name="question{{ $i }}"
                        label="common question{{ $i }}"
                        :default="$model->{'question'.$i} ?? ''"
                    />
                    <x-tomato-admin-rich
                        id="answer{{ $i }}"
                        name="answer{{ $i }}"
                        label="Answer{{ $i }}"
                        :default="$model->{'answer'.$i} ?? ''"
                    />
                </div>
            @endfor
        </div>

        <!-- زر الإضافة -->
        <button type="button" id="add-question" onclick="showNextPair()" style="margin-top: 20px; padding: 8px 12px; background-color: #4CAF50; color: white; border: none; border-radius: 5px;">
            إضافة سؤال
        </button>



        {{--          <x-splade-select :label="__('Default media id')" :placeholder="__('Default media id')" name="default_media_id" :remote-url="route('admin.media.api')" remote-root="data" option-label="name" option-value="id" choices/>--}}

        <div class="flex justify-start gap-2 pt-3">
            <x-tomato-admin-submit label="{{__('Save')}}" :spinner="true"/>
        </div>
    </x-splade-form>
                    </template>
                    
           
                </x-splade-toggle>
            </div>
        </div>
    </div>
</x-tomato-admin-container>
