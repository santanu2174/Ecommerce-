<!--begin::Third Party Plugin(OverlayScrollbars)-->
    <!-- jQuery FIRST -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!--end::jQuery-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ asset('admin/js/adminlte.js') }}"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->
    <!-- OPTIONAL SCRIPTS -->
    <!-- sortablejs -->
    <script
      src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"

    @yield('scripts')
      crossorigin="anonymous"
    ></script>
    <!-- sortablejs -->
    <script>
      new Sortable(document.querySelector('.connectedSortable'), {
        group: 'shared',
        handle: '.card-header',
      });

      const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
      cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
      });
    </script>
    <!-- apexcharts -->
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>
    <!-- ChartJS -->
    <script>
      // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
      // IT'S ALL JUST JUNK FOR DEMO
      // ++++++++++++++++++++++++++++++++++++++++++

      const sales_chart_options = {
        series: [
          {
            name: 'Digital Goods',
            data: [28, 48, 40, 19, 86, 27, 90],
          },
          {
            name: 'Electronics',
            data: [65, 59, 80, 81, 56, 55, 40],
          },
        ],
        chart: {
          height: 300,
          type: 'area',
          toolbar: {
            show: false,
          },
        },
        legend: {
          show: false,
        },
        colors: ['#0d6efd', '#20c997'],
        dataLabels: {
          enabled: false,
        },
        stroke: {
          curve: 'smooth',
        },
        xaxis: {
          type: 'datetime',
          categories: [
            '2023-01-01',
            '2023-02-01',
            '2023-03-01',
            '2023-04-01',
            '2023-05-01',
            '2023-06-01',
            '2023-07-01',
          ],
        },
        tooltip: {
          x: {
            format: 'MMMM yyyy',
          },
        },
      };

      const sales_chart = new ApexCharts(
        document.querySelector('#revenue-chart'),
        sales_chart_options,
      );
      sales_chart.render();
    </script>
    <!-- jsvectormap -->
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
      integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y="
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
      integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY="
      crossorigin="anonymous"
    ></script>
    <!-- jsvectormap -->
    <script>
      // World map by jsVectorMap
      new jsVectorMap({
        selector: '#world-map',
        map: 'world',
      });

      // Sparkline charts
      const option_sparkline1 = {
        series: [
          {
            data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021],
          },
        ],
        chart: {
          type: 'area',
          height: 50,
          sparkline: {
            enabled: true,
          },
        },
        stroke: {
          curve: 'straight',
        },
        fill: {
          opacity: 0.3,
        },
        yaxis: {
          min: 0,
        },
        colors: ['#DCE6EC'],
      };

      const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);
      sparkline1.render();

      const option_sparkline2 = {
        series: [
          {
            data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921],
          },
        ],
        chart: {
          type: 'area',
          height: 50,
          sparkline: {
            enabled: true,
          },
        },
        stroke: {
          curve: 'straight',
        },
        fill: {
          opacity: 0.3,
        },
        yaxis: {
          min: 0,
        },
        colors: ['#DCE6EC'],
      };

      const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);
      sparkline2.render();

      const option_sparkline3 = {
        series: [
          {
            data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21],
          },
        ],
        chart: {
          type: 'area',
          height: 50,
          sparkline: {
            enabled: true,
          },
        },
        stroke: {
          curve: 'straight',
        },
        fill: {
          opacity: 0.3,
        },
        yaxis: {
          min: 0,
        },
        colors: ['#DCE6EC'],
      };

      const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);
      sparkline3.render();
    </script>

     <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>


    <script src="{{ url('admin/js/castom.js') }}"></script>


  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/colreorder/1.5.0/css/colReorder.dataTables.min.css"/>
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css"/>

<!-- jquery  -->
 <!-- Removed duplicate jQuery 3.5.1 -->

 <!-- Datatables js -->

 <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/colreorder/1.5.0/js/dataTables.colReorder.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>


<script>
    $(document).ready(function(){
    $('#subadmin').DataTable();
    $('#brands').DataTable();
    // $('#products').DataTable();
    let categoriesSaveOrder = {!! $categoriesSaveOrder ?? 'null' !!};
    let prouctSaveOrder = {!! $prouctsSaveOrder ?? 'null' !!};

    let categoriesTable = $("#categories").DataTable({
      order: [[0, "desc"]],
      colReorder: {
        order: categoriesSaveOrder
      },
      stateSave: true,
      dom: 'Bfrtip',
      buttons: [
        'colvis'
      ],
      columns: [
        { name: 'id' },
        { name: 'name' },
        { name: 'parent_category' },
        { name: 'url' },
        { name: 'created_on' },
        { name: 'actions', orderable: false }
      ]
    });
    categoriesTable.on('column-reorder', function(){
      let coloumnOrder = categoriesTable.colReorder.order();
      console.log('Column order:', coloumnOrder);
      $.ajax({
  url: "{{ url('admin/save-column-order') }}",
        type: "POST",
        data: {
          _token: "{{ csrf_token() }}",
          table_key: 'categories',
          column_order: coloumnOrder
        },
        success: function(response){
          console.log("categories column order saved:", response);
        }
      });
    });
    let productsTable = $("#products").DataTable({
      order: [[0, "desc"]],
      colReorder: {
        order: {!! $productsSavedOrder ?? 'null' !!}
      },
      stateSave: true,
      dom: 'Bfrtip',
      buttons: [
        'colvis'
      ]
    });
  productsTable.on('column-reorder', function(){
    let coloumnOrder = productsTable.colReorder.order();
    $.ajax({
      url: "{{ url('admin/save-column-order') }}",
      type: "POST",
      data: {
        _token: "{{ csrf_token() }}",
        table_key: 'products',
        column_order: coloumnOrder
      },
      success: function(response){
        console.log("products column order saved:", response);
      }
    });
  });

  productsTable.on('column-visibility', function(e, settings, column, state){
    // Get all hidden columns
    let hidden = [];
    productsTable.columns().every(function(idx){
      if (!this.visible()) {
        hidden.push(idx);
      }
    });
    // Save hidden columns to backend
    console.log('Hidden columns:', hidden);
    $.ajax({
      url: "{{ url('admin/save-column-order') }}",
      type: "POST",
      data: {
        _token: "{{ csrf_token() }}",
        table_key: 'products',
        hidden_columns: JSON.stringify(hidden)
      },
      success: function(response){
        console.log("products hidden columns saved:", response);
      }
    });
  });
  });

  
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script>
  
  Dropzone.autoDiscover = false;

  //main image dropzone
  let  mainImageDropzone = new Dropzone("#mainImageDropzone", {
    url: "{{ route('product.upload.image') }}",
    maxFiles: 1,
    acceptedFiles: "image/*",
    maxFilesize: 0.5,
    addRemoveLinks: true,
    dictDefaultMessage: "drag & drop product image or click to upload",
    headers: {
      'X-CSRF-TOKEN': "{{ csrf_token() }}"
    },
    success: function (file,response){
      document.getElementById('main_image_hidden').value = response.fileName;
    },
    error: function(file, message){
  // Only show custom error message, no alert
  this.removeFile(file);

    },
    init: function(){
      this.on("maxfilesexceeded", function(file){
        this.removeAllFiles();
        this.addFile(file);
        if (!document.getElementById('mainImageDropzoneError')) {
          var errorDiv = document.createElement('div');
          errorDiv.id = 'mainImageDropzoneError';
          errorDiv.style.position = 'fixed';
          errorDiv.style.top = '20px';
          errorDiv.style.left = '50%';
          errorDiv.style.transform = 'translateX(-50%)';
          errorDiv.style.background = '#f44336';
          errorDiv.style.color = '#fff';
          errorDiv.style.padding = '12px 24px';
          errorDiv.style.borderRadius = '6px';
          errorDiv.style.zIndex = '9999';
          errorDiv.style.fontSize = '16px';
          errorDiv.innerText = 'Only one image can be uploaded as the product main image.';
          document.body.appendChild(errorDiv);
          setTimeout(function(){
            if (errorDiv) errorDiv.remove();
          }, 4000);
        }
      });
    }
  });

  //product images drop down
  let productImagesDropzone = new Dropzone('#productImagesDropzone', {
    url: "{{ route('product.upload.images') }}",
    maxFile: 10,
    acceptedFiles: "image/*",
    parallelUploads: 10,
    uploadMultiple: false,
    
    maxFilesize: 0.5,
    addRemoveLinks: true,
    dictDefaultMessage: "drag & drop product image or click to upload",
    headers: {
      'X-CSRF-TOKEN': "{{ csrf_token() }}"
    },
    init: function(){
      this.on("success", function(file,response){
        let hiddenInput = document.getElementById('product_images_hidden');
        let currentVal = hiddenInput.value;

        if(currentVal === ''){
          hiddenInput.value = response.fileName;
        }else{
          hiddenInput.value = currentVal + ',' + response.fileName;
        }
        file.uploadedFileName = response.fileName;
      });
      this.on("removedfile", function(file){
        if(file.uploadedFileName){
          let hiddenInput = document.getElementById('product_images_hidden');
          let currentVal = hiddenInput.value;
          let files = currentVal.split(',');

          files = files.filter(name => name !== file.uploadedFileName);
          hiddenInput.value = files.join(',');

          $.ajax({
            url: "{{ route('product.delete.temp.image') }}",
            type: 'POST',
            data: {fileName: file.uploadedFileName},
            headers: {
              'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
          });
        }
      });
    }
  })


  //product vedio dropzone
  let productVedioDropzone = new Dropzone("#productVideoDropzone", {
    url: "{{ route('product.upload.video') }}",
    maxFile: 1,
    acceptedFiles: "video/*",
    maxFilesize: 2,
    addRemoveLinks: true,
    dictDefaultMessage: "drag & drop product video or click to upload",
    headers: {
      'X-CSRF-TOKEN': "{{ csrf_token() }}"
    },
    success: function (file,response){
      document.getElementById('product_video_hidden').value = response.fileName;
    },
    error: function(file, message){
  // Only show custom error message, no alert
  this.removeFile(file);

    },
    init: function(){
      this.on("maxfilesexceeded", function(file){
        this.removeAllFiles();
        this.addFile(file);
      });
    }
    
  });

  $('#sortable-images').sortable({
    helper: 'clone',
    placeholder: "sortable-placeholder",
    forcePlaceholderSize: true,
    scroll: true,
    axis: 'x',
    update: function(event, ui){
      let sortedIds = [];
      $('#sortable-images .sortable-item').each(function(index){
        sortedIds.push({
          id: $(this).data('id'),
          sort: index
        });
      });
      $.ajax({
        url: "{{ route('admin.products.update-image-sorting') }}",
        method: 'POST',
        data: {
          _token: "{{ csrf_token() }}",
          sorted_images: sortedIds
        }
      });
    }
  })
</script>

@stack('scripts')




