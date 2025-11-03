$(function () {
  const $form = $('#appForm');
  const $btn = $('#submitBtn');
  const $result = $('#result');

  function esc(s) { return $('<div>').text(s ?? '').html(); }
  function row(label, value) {
    return `<div class="row"><div class="label">${label}</div><div class="value">${value}</div></div>`;
  }
  function showError(msg) {
    $result.removeClass('hidden').html(
      `<div class="card error">
         <div class="card-header">Error</div>
         <div class="card-body"><p>${msg}</p></div>
       </div>`
    );
  }

  $form.on('submit', function (e) {
    e.preventDefault();

    if (!this.reportValidity()) return; // use built-in validation

    $btn.prop('disabled', true).text('Submitting…');
    $result.addClass('hidden').empty();

    try {
      const data = Object.fromEntries(new FormData(this).entries());
      const skills = [];
      // collect checkbox array values
      $form.find('input[name="skills[]"]:checked').each(function () { skills.push($(this).val()); });

      // simple extra validation examples (client-side only)
      if (!data.gender) return showError('Please select a gender.');
      if (!data.program) return showError('Please choose a program.');

      const skillsDisplay = skills.length ? skills.map(esc).join(', ') : 'None';
      const address = `${esc(data.address)}${data.city ? ', ' + esc(data.city) : ''}${data.state ? ', ' + esc(data.state) : ''}${data.zip ? ' ' + esc(data.zip) : ''}`
        .replace(/\n/g, '<br>');

      const html = `
        <div class="card success">
          <div class="card-header">Application Submitted (Client-side Preview)</div>
          <div class="card-body">
            ${row('Name', esc(data.full_name))}
            ${row('Email', esc(data.email))}
            ${row('Phone', esc(data.phone))}
            ${row('Gender', esc((data.gender||'').charAt(0).toUpperCase() + (data.gender||'').slice(1)))}
            ${row('Date of Birth', esc(data.dob))}
            ${row('Address', address)}
            ${row('Program', esc(data.program))}
            ${row('Skills', skillsDisplay)}
          </div>
        </div>`;

      $result.removeClass('hidden').html(html);
      document.getElementById('result').scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (err) {
      showError('Something went wrong while rendering the submission.');
      // console.error(err);
    } finally {
      $btn.prop('disabled', false).text('Submit');
    }
  });
});
