const productColumns = [
    {
        data: null,
        orderable: false,
        className: 'fsc-text-column-center',
        width: '80px',
        render: (data) => {
            return `
                <div class='fsc-d-flex fsc-flex-row fsc-gap-2 fsc-items-center fsc-justify-center'>
                    <div class='fshp-image-table fsc-w-16 fsc-h-16'>
                        <img src='${data.image}' alt='${data.name}'>
                    </div>
                </div>
            `;
        }
    },
    {
        data: 'name',
        orderable: false,
    },
    {
        data: 'sku',
        orderable: false
    },
    {
        data: 'price',
        orderable: false,
        className: 'fsc-text-column-center',
    },
    {
        data: null,
        orderable: false,
        render: (data) => {
            
            return data.category.map(cat => cat).join(', ');
        }
    },
    {
        data: 'stock',
        orderable: false,
        className: 'fsc-text-column-center',
    },
    {
        data: 'status',
        orderable: false,
        className: 'fsc-text-column-center fsc-capitalize',
        render: (status) => {
            const statusColor = status === "In Stock" ? "success" : "danger";

            return `
                <span class="fsc-px-3 fsc-py-2 fsc-rounded-2 fsc-flex-shrink-0 fsc-bg-${statusColor}-100 fsc-text-${statusColor}-800">${status}</span>
            `;
        }
    },
    {
        data: null,
        orderable: false,
        render: (data) => {
            return `
                <div class="fsc-d-flex fsc-justify-center">
                    <button type="button" id="fshp-delete" data-id="${data.id}" data-btn="fsc-btn" class="fsc-btn-action fsc-btn-danger">
                        <i class="icon iconsax-trash" style="font-size: 16px;"></i> Delete
                    </button>
                </div>
            `;
        }
    },
]