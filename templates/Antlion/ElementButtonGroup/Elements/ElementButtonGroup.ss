<% cached $ID, $LastEdited, $Links.Count, $Links.Max('LastEdited') %>
<% if $Title && $ShowTitle %>
    <% with $HeadingTag %>
        <{$Me} class="element-title">$Up.Title.XML</{$Me}>
    <% end_with %>
<% end_if %>

<% if $Links.Exists %>
<div class="button-group stacked-for-small $ButtonGroupClasses">
    <% loop $Links %>
        <a class="button $CssClass $ExtraClass"<% if $ModalTarget %> data-remodal-target="$ModalTarget"<% else %> href="$URL"<% end_if %><% if $OpenInNew %> target="_blank" rel="noopener noreferrer"<% end_if %>>$Title.XML</a>
    <% end_loop %>
</div>
<% end_if %>
<% end_cached %>
