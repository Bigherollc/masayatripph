  <style>
      .article-contaner {
          height: 20rem;
          position: relative;
          background-size: cover;
          background-position: center;
          background-repeat: no-repeat;
          overflow: hidden;
      }

      .article-backdrop {
          position: absolute;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background-color: rgba(0, 0, 0, 0.422);
          transition: backdrop-filter 300ms ease-in-out;
          backdrop-filter: none;
      }


      .article-contaner:hover .article-backdrop {
          backdrop-filter: blur(5px);
      }

      .article-desc {
          position: absolute;
          z-index: 1;
      }

      .custom-offcanvas {
          width: 100%;
          max-width: 720px;
          border: 0;
      }

      .custom-font-h6 {
          font-weight: 400;
          font-size: 14px;
      }
  </style>

  <div class="{{ $style }} px-2 ">
      <div class="d-flex flex-column justify-content-end article-contaner p-3 py-4 rounded" style="background-image: url('{{ $image }}')">
          <div class="article-desc">
              <h3 class="text-white one-truncated">{{ $title }}</h3>
              <p class="two-truncated text-white">
                  {{ $description }}
              </p>
              <a href="/article/{{$articleID}}" class="text-white btn bg-theme">
                  {{ __('messages.see_more') }}
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                  </svg>
              </a>
          </div>
          <div class="article-backdrop"></div>
      </div>
  </div>





