<div
  class="flex justify-center"
  wire:ignore
  x-on:{{ $getTokenSpentEvent() }}.window="renewToken()"
  x-data="{
    response: $wire.$entangle('{{ $getStatePath() }}'),
    language: @js($getLanguage()),
    widgetId: null,
    init() {
      if (typeof grecaptcha !== 'undefined') {
        grecaptcha.ready(() => {
          this.renderCaptcha()
        })

        return
      }

      const scriptUrl = new URL('{{ $getScriptUrl() }}', location.href)

      if (this.language) {
        scriptUrl.searchParams.set('hl', this.language)
      }

      const script = document.createElement('script')
      script.src = scriptUrl.href
      script.async = true
      script.defer = true
      script.onload = () => {
        grecaptcha.ready(() => {
          this.renderCaptcha()
        })
      }
      document.head.appendChild(script)
    },
    renderCaptcha() {
      this.widgetId = grecaptcha.render(this.$refs.captcha, {
        sitekey: '{{ $getSiteKey() }}',
        ...@js(array_filter(["theme" => $getTheme(), "size" => $getSize()])),
        callback: (token) => {
          this.response = token
        },
        'expired-callback': () => {
          this.response = ''
        },
        'error-callback': () => {
          this.response = ''
        },
      })
    },
    renewToken() {
      this.response = ''
      grecaptcha.reset(this.widgetId)
    },
  }"
>
  <div x-ref="captcha"></div>
</div>
