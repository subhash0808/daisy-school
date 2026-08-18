<?php if ($this->session->has_userdata('admin')) { ?>
<style>
.context-help-button{position:fixed;right:22px;bottom:22px;width:48px;height:48px;border:0;border-radius:50%;background:#168aad;color:#fff;font-size:20px;z-index:1040;box-shadow:0 5px 18px rgba(20,46,63,.28)}.context-help-button:hover,.context-help-button:focus{background:#116e8b;color:#fff;outline:0}.context-help-drawer{position:fixed;right:-390px;top:0;width:380px;max-width:92vw;height:100vh;background:#fff;z-index:1060;box-shadow:-6px 0 22px rgba(21,39,52,.2);transition:right .22s ease;display:flex;flex-direction:column}.context-help-drawer.open{right:0}.context-help-head{padding:17px 18px;border-bottom:1px solid #dfe7ec;display:flex;align-items:center;justify-content:space-between}.context-help-head h4{margin:0;font-size:17px;font-weight:700}.context-help-close{border:0;background:transparent;font-size:20px;color:#657582}.context-help-body{padding:16px;overflow:auto;flex:1;background:#f5f8fa}.context-help-item{display:block;background:#fff;border:1px solid #dfe7ec;border-radius:5px;padding:13px;margin-bottom:10px;color:#243342!important;text-decoration:none!important}.context-help-item:hover{border-color:#168aad;box-shadow:0 3px 10px rgba(28,47,66,.08)}.context-help-item strong{display:block;margin-bottom:4px}.context-help-item small{color:#71808d}.context-help-item p{margin:6px 0 0;color:#60717e;line-height:1.4}.context-help-empty{text-align:center;padding:35px 12px;color:#71808d}.context-help-footer{padding:13px 16px;border-top:1px solid #dfe7ec}.context-help-overlay{position:fixed;inset:0;background:rgba(16,29,39,.38);z-index:1050;display:none}.context-help-overlay.open{display:block}@media(max-width:600px){.context-help-button{right:15px;bottom:15px}.context-help-drawer{width:340px}}
</style>
<button type="button" class="context-help-button" id="contextHelpButton" title="Help for this screen" aria-label="Help for this screen"><i class="fa fa-question"></i></button>
<div class="context-help-overlay" id="contextHelpOverlay"></div>
<aside class="context-help-drawer" id="contextHelpDrawer" aria-hidden="true">
    <div class="context-help-head"><h4><i class="fa fa-life-ring"></i> Help for this screen</h4><button type="button" class="context-help-close" id="contextHelpClose" aria-label="Close"><i class="fa fa-times"></i></button></div>
    <div class="context-help-body" id="contextHelpBody"><div class="context-help-empty"><i class="fa fa-spinner fa-spin fa-2x"></i><p>Finding relevant guides...</p></div></div>
    <div class="context-help-footer"><a href="<?php echo site_url('helpcenter'); ?>" class="btn btn-primary btn-block"><i class="fa fa-search"></i> Open Help Center</a></div>
</aside>
<script>
(function($){
    var loaded = false;
    function closeContextHelp(){ $('#contextHelpDrawer,#contextHelpOverlay').removeClass('open'); $('#contextHelpDrawer').attr('aria-hidden','true'); }
    $('#contextHelpButton').on('click', function(){
        $('#contextHelpDrawer,#contextHelpOverlay').addClass('open'); $('#contextHelpDrawer').attr('aria-hidden','false');
        if (loaded) return;
        loaded = true;
        $.getJSON('<?php echo site_url('helpcenter/context'); ?>', {path:'<?php echo html_escape($this->uri->uri_string()); ?>'}, function(response){
            var html = '';
            if (response.items && response.items.length) {
                $.each(response.items, function(_, item){
                    html += '<a class="context-help-item" href="'+item.url+'"><small>'+escapeHelp(item.category)+'</small><strong>'+escapeHelp(item.title)+'</strong><p>'+escapeHelp(item.summary || '')+'</p></a>';
                });
            } else {
                html = '<div class="context-help-empty"><i class="fa fa-book fa-2x"></i><h4>No screen-specific guide yet</h4><p>Help Center me search karein. Super Admin is screen ke liye article map kar sakta hai.</p></div>';
            }
            $('#contextHelpBody').html(html);
        }).fail(function(){ $('#contextHelpBody').html('<div class="context-help-empty"><p>Help load nahi ho saka. Help Center directly open karein.</p></div>'); });
    });
    $('#contextHelpClose,#contextHelpOverlay').on('click', closeContextHelp);
    $(document).on('keyup', function(e){ if(e.keyCode===27) closeContextHelp(); });
    function escapeHelp(value){ return $('<div>').text(value || '').html(); }
})(jQuery);
</script>
<?php } ?>
