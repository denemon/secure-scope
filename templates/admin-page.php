<?php
/**
 * Admin page template.
 *
 * Included from Pyro_Scope\Admin_Page::render().
 * Available variables: $settings_status (?bool), $rejected_whitelist (list<string>),
 * $scan_results_html (string), $options (array), $last_scan_timestamp (mixed)
 *
 * @var ?bool                 $settings_status
 * @var list<string>          $rejected_whitelist
 * @var string                $scan_results_html
 * @var array<string, mixed>  $options
 * @var mixed                 $last_scan_timestamp
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

( static function ( ?bool $settings_status, array $rejected_whitelist, string $scan_results_html, array $options, mixed $last_scan_timestamp ): void {
	?>
<div class="wrap">
	<h1>Pyro Scope</h1>
		<?php if ( true === $settings_status ) : ?>
		<div class="notice notice-success is-dismissible"><p>設定を保存しました。</p></div>
		<?php elseif ( false === $settings_status ) : ?>
		<div class="notice notice-error"><p>設定を保存できませんでした。</p></div>
	<?php endif; ?>
		<?php if ( true === $settings_status && array() !== $rejected_whitelist ) : ?>
		<div class="notice notice-warning is-dismissible">
			<p><?php echo (int) count( $rejected_whitelist ); ?>件の無効なホワイトリストパスを除外しました（ABSPATHからの相対パスのみ指定できます）。</p>
		</div>
	<?php endif; ?>

	<p class="pyro-scope-last-scan">
		<?php
		if ( $last_scan_timestamp ) {
			$formatted_date = wp_date(
				get_option( 'date_format' ) . ' H:i:s',
				(int) $last_scan_timestamp
			);
			// wp_date() はフォーマットに失敗すると false を返す。
			echo '<strong>最終スキャン実行日時:</strong> ' . esc_html( (string) $formatted_date );
		} else {
			echo 'まだスキャンは実行されていません。';
		}
		?>
	</p>

	<button id="pyro-scope-run-scan" class="button button-primary">手動スキャンを実行</button>
	<div id="pyro-scope-progress-container" class="pyro-scope-progress-container">
		<div id="pyro-scope-progress-bar" class="pyro-scope-progress-bar" role="progressbar" aria-label="スキャン進捗" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>
	</div>
	<pre id="pyro-scope-scan-log" class="pyro-scope-scan-log" aria-live="polite"></pre>

	<div id="pyro-scope-results-container" aria-live="polite">
		<?php
		// Results_Renderer::render() は内部で全動的値を esc_html 済み
        // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $scan_results_html;
		?>
	</div>

	<hr>
	<h2>設定</h2>
	<form method="post">
		<?php wp_nonce_field( 'pyro_scope_settings_nonce' ); ?>
		<table class="form-table">
			<tr>
				<th scope="row">ファイル &amp; DBスキャン</th>
				<td>
					<label>
						<input type="checkbox" name="enable_scanner" value="1" <?php checked( ! empty( $options['enable_scanner'] ) ); ?>>
						有効
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row">コアファイル整合性チェック</th>
				<td>
					<label>
						<input type="checkbox" name="enable_integrity" value="1" <?php checked( ! empty( $options['enable_integrity'] ) ); ?>>
						有効
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row">プラグイン更新チェック</th>
				<td>
					<label>
						<input type="checkbox" name="enable_updates" value="1" <?php checked( ! empty( $options['enable_updates'] ) ); ?>>
						有効
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row">ホワイトリストパス</th>
				<td>
					<?php
						$paths = is_array( $options['whitelist_paths'] ?? null ) ? $options['whitelist_paths'] : array();
					?>
					<textarea name="whitelist_paths" rows="5" cols="60" class="large-text"><?php echo esc_textarea( implode( "\n", $paths ) ); ?></textarea>
					<p class="description">スキャン除外パス（ABSPATHからの相対パス、1行に1つ）</p>
				</td>
			</tr>
		</table>
		<p class="submit">
			<input type="submit" name="pyro_scope_save_settings" class="button button-primary" value="設定を保存">
		</p>
	</form>
</div>
	<?php
} )( $settings_status, $rejected_whitelist, $scan_results_html, $options, $last_scan_timestamp );
