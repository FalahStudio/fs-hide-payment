const paymentColumns = [
    {
        data: null,
        orderable: false,
        render: (data) => {
            return `
                <div class='fsc-d-flex fsc-flex-row fsc-gap-2 fsc-items-center fsc-justify-center'>
                    <div class='fshp-image-table fsc-w-11 fsc-h-11'>
                        <img src='${data.icon.url}' alt='${data.title}'>
                    </div>
                </div>
            `;
        }
    },
    {
        data: 'title',
        orderable: false,
    },
    {
        data: 'desc',
        orderable: false,
    },
    {
        data: 'product',
        orderable: false,
        className: 'fsc-space-nowrap fsc-text-column-center',
    },
    { 
        data: 'enabled', 
        orderable: false,
        render: (val) => {
            const enabled = val === 'yes';
            const status = enabled ? "Active" : "Inactive";
            const classes = enabled ? "fsc-bg-success-100 fsc-text-success-800" : "fsc-bg-danger-100 fsc-text-danger-800";

            return `
                <div class="fsc-d-flex fsc-justify-center">
                    <span class="fsc-px-3 fsc-py-2 fsc-rounded-2 fsc-flex-shrink-0 ${classes}">${status}</span>
                </div>
            `;
        }
    },
    {
        data: null,
        orderable: false,
        render: (data) => `
            <div class="fsc-d-flex fsc-justify-center fsc-items-center fsc-gap-2">
                <a href="${data.redirect}" data-btn="fsc-btn" class="fsc-btn-action fsc-btn-info">
                    <i class="icon iconsax-eye" style="font-size: 16px;"></i> View
                </a>
                <button type="button" id="fshp-update-image" data-btn="fsc-btn" data-payment="${btoa(JSON.stringify(data))}" data-modal="updateImage" class="fsc-btn-action fsc-btn-warning">
                    <i class="icon iconsax-edit" style="font-size: 16px;"></i> Edit
                </button>
            </div>
        `
    }
];
