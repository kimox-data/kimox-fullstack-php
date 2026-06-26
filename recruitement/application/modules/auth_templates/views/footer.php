</div>
      <!-- /Main body -->

      <!-- Main footer -->
      <div id="main-footer">
        <nav class="navbar navbar-expand navbar-light bg-white small shadow-sm">
          <span class="navbar-text">
            2024 © Robinson Recruitment - poword by <a href="mailto:hakimbuyondo@gmail.com" style="text-decoration: none;">Splint Investments LTD</a>
          </span>
        </nav>
      </div>
      <!-- /Main footer -->

    </div>
    <!-- /Main -->

  </div>
  <!-- /Wrapper -->

  <!-- Required JS -->
  <script src="<?php echo base_url();?>auth_data/assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url();?>auth_data/assets/vendor/simplebar/simplebar.min.js"></script>
  <script src="<?php echo base_url();?>auth_data/assets/js/script.min.js"></script>

  <script src="<?php echo base_url();?>auth_data/assets/js/settings.min.js"></script>

  <script src="<?php echo base_url();?>auth_data/assets/vendor/apexcharts/apexcharts.min.js"></script>

  <script src="<?php echo base_url();?>auth_data/assets/vendor/jquery/jquery.slim.min.js"></script>
  <script src="<?php echo base_url();?>auth_data/assets/vendor/summernote/summernote-lite.min.js"></script>
  <script src="<?php echo base_url();?>auth_data/assets/vendor/dselect/dselect.min.js"></script>
  <script src="<?php echo base_url();?>auth_data/assets/vendor/flatpickr/flatpickr.min.js"></script>
  <script src="<?php echo base_url();?>auth_data/assets/vendor/slugify/slugify.min.js"></script>

  <script src="<?php echo base_url();?>auth_data/assets/vendor/photoswipe/photoswipe.min.js"></script>
  <script src="<?php echo base_url();?>auth_data/assets/vendor/photoswipe/photoswipe-ui-default.min.js"></script>
  <script>
    $(function() {

      summernoteStyle()

      $('.summernote').summernote({
        height: 274,
        callbacks: {
          onChange: function(contents, $editable) {
            // fix https://github.com/summernote/summernote/issues/2631
            if ($(this).summernote('isEmpty') && contents != '') {
              $(this).summernote('code', '')
            }
          }
        }
      })

    })

    dselect(document.querySelector('#blogLabels'), {
      search: true,
      creatable: true,
    })

    flatpickr('.datetimepicker-inline', {
      enableTime: true,
      inline: true
    })

    document.getElementById('blogTitle').addEventListener('input', function() {
      let permalink = 'blog-title'
      if (this.value != '') {
        permalink = slugify(this.value, {
          remove: /[*+~.()'"!:@,]/g, // remove symbols
          lower: true // convert to lowercase
        })
      }
      permalink = `http://example.com/${permalink}.html`
      document.querySelector('#permalink').value = permalink
    })

    // Example starter JavaScript for disabling form submissions if there are invalid fields
    void(function() {
      document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }

          form.classList.add('was-validated')
        })
      })
    })()
  </script>
  <script>
    window.Apex = {
      chart: {
        parentHeightOffset: 0,
        toolbar: {
          show: false,
        },
      },
      grid: {
        padding: {
          left: 0,
          right: 0,
        },
      },
    }

    // Campaign Sent
    new ApexCharts(document.querySelector('#campaign-sent-chart'), {
      chart: {
        type: 'bar',
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      plotOptions: {
        bar: {
          columnWidth: '60%',
        },
      },
      colors: ['#6366f1'],
      series: [{
        data: [25, 66, 41, 89, 63, 25, 44, 12, 36, 9, 54],
      }, ],
      labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
      xaxis: {
        crosshairs: {
          width: 1,
        },
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function(o) {
              return ''
            },
          },
        },
        marker: {
          show: false,
        },
      },
    }).render()

    // New leads
    new ApexCharts(document.querySelector('#new-leads-chart'), {
      chart: {
        type: 'line',
        height: 60,
        sparkline: {
          enabled: true,
        },
      },
      series: [{
        data: [25, 66, 41, 89, 63, 25, 44, 12, 36, 9, 54],
      }, ],
      stroke: {
        width: 2,
        curve: 'smooth',
      },
      markers: {
        size: 0,
      },
      colors: ['#16a34a'],
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function(o) {
              return ''
            },
          },
        },
        marker: {
          show: false,
        },
      },
    }).render()

    // Deals
    new ApexCharts(document.querySelector('#deals-chart'), {
      chart: {
        type: 'bar',
        height: 60,
        sparkline: {
          enabled: true,
        },
      },
      plotOptions: {
        bar: {
          columnWidth: '60%',
        },
      },
      colors: ['#6366f1'],
      series: [{
        data: [12, 14, 2, 47, 42, 15, 47, 75, 65, 19, 14],
      }, ],
      labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
      xaxis: {
        crosshairs: {
          width: 1,
        },
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function(o) {
              return ''
            },
          },
        },
        marker: {
          show: false,
        },
      },
    }).render()

    // Booked Revenue
    new ApexCharts(document.querySelector('#booked-revenue-chart'), {
      chart: {
        type: 'bar',
        height: 60,
        sparkline: {
          enabled: true,
        },
      },
      plotOptions: {
        bar: {
          columnWidth: '60%',
        },
      },
      colors: ['#16a34a'],
      series: [{
        data: [47, 45, 74, 14, 56, 74, 14, 11, 7, 39, 82],
      }, ],
      labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
      xaxis: {
        crosshairs: {
          width: 1,
        },
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function(o) {
              return ''
            },
          },
        },
        marker: {
          show: false,
        },
      },
    }).render()

    // Campaigns
    new ApexCharts(document.querySelector('#dash-campaigns-chart'), {
      chart: {
        height: 304,
        type: 'radialBar',
      },
      colors: ['#facc15', '#6366f1', '#16a34a'],
      series: [86, 36, 50],
      labels: ['Total Sent', 'Reached', 'Opened'],
      plotOptions: {
        radialBar: {
          track: {
            margin: 8,
          },
        },
      },
    }).render()

    // Revenue
    new ApexCharts(document.querySelector('#dash-revenue-chart'), {
      chart: {
        height: 300,
        type: 'line',
        toolbar: {
          show: false,
        },
      },
      stroke: {
        curve: 'smooth',
        width: 2,
      },
      series: [{
          name: 'Total Revenue',
          type: 'area',
          data: [44, 55, 31, 47, 31, 43, 26, 41, 31, 47, 33, 43],
        },
        {
          name: 'Total Pipeline',
          type: 'line',
          data: [55, 69, 45, 61, 43, 54, 37, 52, 44, 61, 43, 56],
        },
      ],
      fill: {
        type: 'solid',
        opacity: [0.35, 1],
      },
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      markers: {
        size: 0,
      },
      colors: ['#16a34a', '#ef4444'],
      yaxis: [{
        title: {
          text: 'Revenue (USD)',
        },
        min: 0,
      }, ],
      tooltip: {
        shared: true,
        intersect: false,
        y: {
          formatter: function(o) {
            return void 0 !== o ? o.toFixed(0) + 'k' : o
          },
        },
      },
      grid: {
        borderColor: '#f1f3fa',
        padding: {
          bottom: 5,
        },
      },
      legend: {
        fontSize: '14px',
        fontFamily: '14px',
        offsetY: 5,
      },
      responsive: [{
        breakpoint: 600,
        options: {
          yaxis: {
            show: false,
          },
          legend: {
            show: false,
          },
        },
      }, ],
    }).render()
  </script>
    <script>
    // Collect photoswipe items
    const parseItem = container => {
      let items = []
      container.querySelectorAll('.open-ps').forEach(el => {
        const size = el.dataset.size.split('x')
        items.push({
          w: parseInt(size[0], 10),
          h: parseInt(size[1], 10),
          src: el.href,
          msrc: el.previousElementSibling.src,
          thumb: el.previousElementSibling,
        })
      })
      return items
    }

    // Photoswipe config
    const openGallery = function(activeIndex, items) {
      activeIndex = typeof activeIndex !== 'undefined' ? activeIndex - 1 : 0
      const options = {
        index: activeIndex,
        history: false,
        getThumbBoundsFn: function(activeIndex) {
          const pageYScroll = window.pageYOffset || document.documentElement.scrollTop
          const rect = items[activeIndex].thumb.getBoundingClientRect()
          return {
            x: rect.left,
            y: rect.top + pageYScroll,
            w: rect.width
          }
        }
      }
      const gallery = new PhotoSwipe(document.querySelector('.pswp'), PhotoSwipeUI_Default, items, options)
      gallery.init()
    }

    // Gallery
    const photos = document.querySelector('.photos')
    const items = parseItem(photos)
    photos.querySelectorAll('.open-ps').forEach(el => {
      el.addEventListener('click', function(e) {
        openGallery(this.dataset.index, items)
        e.preventDefault()
      })
    })
  </script>
</body>


<!-- Mirrored from mimity-admin904.netlify.app/dashboard-crm by HTTrack Website Copier/3.x [XR&CO'2017], Wed, 20 Mar 2024 22:14:36 GMT -->
</html>