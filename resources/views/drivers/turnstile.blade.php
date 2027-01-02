<div
  class="flex justify-center"
  wire:ignore
  x-on:{{ $getTokenSpentEvent() }}.window="renewToken()"
  x-data="{
    response: $wire.$entangle('{{ $getStatePath() }}'),
    widgetId: null,
    init() {
      if (typeof turnstile !== 'undefined') {
        this.renderCaptcha()

        return
      }

      const script = document.createElement('script')
      script.src = '{{ $getScriptUrl() }}'
      script.async = true
      script.defer = true
      script.onload = () => this.renderCaptcha()
      document.head.appendChild(script)
    },
    renderCaptcha() {
      this.widgetId = turnstile.render(this.$refs.captcha, {
        sitekey: '{{ $getSiteKey() }}',
        ...@js(array_filter(["theme" => $getTheme(), "size" => $getSize(), "language" => $getLanguage()])),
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
      turnstile.reset(this.widgetId)
    },
  }"
>
  <div x-ref="captcha"></div>
</div>
