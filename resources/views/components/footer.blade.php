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
                © {{ date('Y') }}
            </span>

        </div>


        <div class="crm-footer-right">

            <span>
                Developed by
                <a href="https://elitewebs.in" target="_blank" rel="noopener noreferrer">Elite Webs</a>
            </span>

        </div>

    </div>

</footer>
