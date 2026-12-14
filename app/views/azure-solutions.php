<section class="wrap scope" id="plans" aria-labelledby="azure-solutions">
    <h2 id="azure-solutions">Microsoft Azure solutions</h2>
    <div class="scope-panel">
        <dl>
            <div>
                <dt>Identity and access</dt>
                <dd>We use Microsoft Entra ID (formerly Azure Active Directory) to organize accounts and groups. We’ll help you decide who needs access to each application and how to update permissions when roles change.</dd>
            </div>
            <div>
                <dt>Virtual machines and storage</dt>
                <dd>We’ll review the processing power, memory and storage your applications use. Then we’ll recommend an Azure configuration and test it with a typical workday’s tasks.</dd>
            </div>
            <div>
                <dt>Azure Backup and recovery</dt>
                <dd>We’ll agree on what to back up, how often and how long to keep it. A test restore lets your team check that the recovered files open and contain the data you expect.</dd>
            </div>
            <div>
                <dt>Network connectivity</dt>
                <dd>We’ll plan a connection between your office network and Azure, then check that staff at each location can reach the applications they use.</dd>
            </div>
        </dl>
        <div class="scope-footer" id="offers">
            <p>Your proposal will list US Digi Care’s setup and support fees separately from estimated Azure charges.</p>
            <a class="button" href="?plan=<?= rawurlencode($plans[0]) ?>#contact" data-plan="<?= escape($plans[0]) ?>" aria-haspopup="dialog" aria-label="Request a quote for Microsoft Azure">Request a quote</a>
        </div>
    </div>
    <p class="azure-estimate">
        <a href="https://azure.microsoft.com/en-us/pricing/calculator/" target="_blank" rel="noopener noreferrer">
            <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true">
                <rect x="4" y="2" width="16" height="20" rx="2"/><path d="M8 7h8M8 12h.1m3.9 0h.1m3.9 0h.1M8 17h.1m3.9 0h.1m3.9 0h.1" stroke-width="2.1"/>
            </svg>
            <span>Open the Azure pricing calculator</span>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 13 13 3M4 3h9v9"/></svg>
        </a>
        <span>Estimate usage costs on Microsoft’s website. Opens in a new tab.</span>
    </p>
</section>
