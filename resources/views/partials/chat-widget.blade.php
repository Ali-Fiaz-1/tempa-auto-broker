<button class="chat-fab" type="button" data-chat-fab aria-label="Open assistant">
    <x-icon name="chat" :size="24" />
</button>

<div class="chat-panel" data-chat-panel role="dialog" aria-label="Tampa Auto Broker assistant">
    <div class="chat-panel__head">
        <span class="brand__mark" aria-hidden="true" style="width:30px;height:30px;border-radius:8px">
            <x-icon name="spark" :size="15" />
        </span>
        <div style="flex:1">
            <b>Broker Assistant</b><br>
            <span>● online, {{ config('broker.business.hours') }}</span>
        </div>
        <button type="button" data-chat-close aria-label="Close" style="background:none;border:none;color:var(--text-dim)">
            <x-icon name="x" :size="18" />
        </button>
    </div>
    <div class="chat-log" data-chat-log></div>
    <div class="chat-quick" data-chat-quick></div>
    <form class="chat-form" data-chat-form>
        <input type="text" name="message" placeholder="Ask about a car, financing…" autocomplete="off" aria-label="Message">
        <button type="submit" aria-label="Send"><x-icon name="send" :size="16" /></button>
    </form>
</div>
