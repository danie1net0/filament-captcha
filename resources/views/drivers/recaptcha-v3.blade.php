<div
  wire:ignore
  x-on:{{ $getTokenSpentEvent() }}.window="renewToken()"
  x-data="{
    response: $wire.$entangle('{{ $getStatePath() }}'),
    siteKey: '{{ $getSiteKey() }}',
    action: '{{ $getDriver()->getAction() }}',
    renewalInterval: null,
    init() {
      // The token expires in two minutes, before many visitors finish the form
      this.renewalInterval = setInterval(() => this.renewToken(), 90000)

      if (typeof grecaptcha !== 'undefined') {
        grecaptcha.ready(() => {
          this.renewToken()
        })

        return
      }

      const script = document.createElement('script')
      script.src = '{{ $getScriptUrl() }}'
      script.async = true
      script.defer = true
      script.onload = () => {
        grecaptcha.ready(() => {
          this.renewToken()
        })
      }
      document.head.appendChild(script)
    },
    renewToken() {
      grecaptcha.execute(this.siteKey, { action: this.action }).then((token) => {
        this.response = token
      })
    },
    destroy() {
      clearInterval(this.renewalInterval)
    },
  }"
>
  <input type="hidden" x-model="response" />
</div>
