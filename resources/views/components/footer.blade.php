<footer class="crm-footer">

    <div class="crm-footer-inner">

        <div class="crm-footer-left">

            <div class="crm-footer-brand">

                <span class="crm-footer-brand-icon">
                    <i class="bi bi-car-front-fill"></i>
                </span>

                <span>
                    {{ $crmSettings['company_name'] }}
                </span>

            </div>

        </div>


        <div class="crm-footer-center">

            <span>
                © {{ date('Y') }} {{ $crmSettings['company_name'] }}
            </span>

        </div>


        <div class="crm-footer-right">

            <span>
                All rights reserved.
            </span>

        </div>

    </div>

</footer>
