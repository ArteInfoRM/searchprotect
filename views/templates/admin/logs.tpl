{**
 * SearchProtect - Admin log table template
 *
 * @author    Tecnoacquisti.com
 * @copyright 2026 Tecnoacquisti.com - Arte e Informatica di Loris Modena e c. s.a.s.
 * @license   MIT
 *}

<div class="panel">
  <div class="panel-heading">{$sp_today|escape:'html':'UTF-8'}</div>
  <table class="table">
    <tbody>
      {foreach from=$sp_counts item=counter}
        <tr><th scope="row">{$counter.label|escape:'html':'UTF-8'}</th><td>{$counter.total|intval}</td></tr>
      {foreachelse}
        <tr><td>{$sp_none|escape:'html':'UTF-8'}</td></tr>
      {/foreach}
    </tbody>
  </table>
</div>
{if !empty($sp_rows)}
  <div class="panel">
    <div class="panel-heading">{$sp_label_title|escape:'html':'UTF-8'}</div>
    <table class="table">
      <thead>
        <tr>
          <th>{$sp_label_date|escape:'html':'UTF-8'}</th>
          <th>{$sp_label_reason|escape:'html':'UTF-8'}</th>
        </tr>
      </thead>
      <tbody>
        {foreach from=$sp_rows item=row}
          <tr>
            <td>{$row.blocked_at|escape:'html':'UTF-8'}</td>
            <td>{$row.reason|escape:'html':'UTF-8'}</td>
          </tr>
        {/foreach}
      </tbody>
    </table>
  </div>
{/if}
