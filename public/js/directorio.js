var filtersConfig = {
    base_path: (typeof window.TF_BASE_PATH !== 'undefined' ? window.TF_BASE_PATH : '/tablefilter/'),
    col_number_format: [null, null, 'US', 'US', 'US'],  
    col_0: 'input',        
    col_1: 'select',
    col_2: 'none',
    col_3: 'input',
    col_4: 'input',
    col_5: 'input',
    col_6: 'input',
    col_7: 'input',
    col_8: 'select',
    display_all_text: "<TODOS>", 
    
    paging: {
        results_per_page: ['Registros: ', [100, 200, 500, 800]]
    },
    alternate_rows: true,
    rows_counter: true,
    btn_reset: true,
    loader: true,
    status_bar: true,
    mark_active_columns: {
        highlight_column: true
    },
    highlight_keywords: true,
    no_results_message: true,

    extensions: [{ name: 'sort' }],
    filters_cell_tag: 'th',

    themes: [{
        name: 'transparent'
    }]
};

if (document.getElementById('table9')) {
    try {
        var tf = new TableFilter('table9', filtersConfig);
        tf.init();
        window.tf = tf;
    } catch(e) {
        console.warn('TableFilter init notice:', e);
    }
}
