<footer class="crm-footer">

    <div class="crm-footer-inner">

        <div class="crm-footer-left">

            <div class="crm-footer-brand">

                <span class="crm-footer-brand-icon">
                    @if(!empty($crmSettings['logo_path']))
                        <img src="{{ asset('storage/'.$crmSettings['logo_path']) }}" alt="{{ $crmSettings['company_name'] }}" class="crm-footer-logo">
                    @else
                        <img src="{{ asset('assets/images/logo.png') }}" alt="{{ $crmSettings['company_name'] }} logo" class="crm-footer-logo">
                    @endif
                </span>

            </div>

        </div>


        <div class="crm-footer-center">

            <span>
                © {{ date('Y') }} {{ $crmSettings['company_name'] }}
            </span>

            @if($crmSettings['contact_address'] || $crmSettings['contact_phone'] || $crmSettings['contact_email'])
                <div class="small text-muted mt-1">
                    {{ $crmSettings['contact_address'] }}
                    @if($crmSettings['contact_phone']) · {{ $crmSettings['contact_phone'] }} @endif
                    @if($crmSettings['contact_email']) · {{ $crmSettings['contact_email'] }} @endif
                </div>
            @endif

        </div>


        <div class="crm-footer-right">

            <span>
                Developed by
                <a href="https://elitewebs.in" target="_blank" rel="noopener noreferrer">Elite Webs</a>
            </span>

        </div>

    </div>

</footer>
