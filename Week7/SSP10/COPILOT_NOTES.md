# COPILOT_NOTES.md SSP10 (Week 7)

## Ex 19-01 — Regular Expressions

### Accepted
- Used filter_var($email, FILTER_VALIDATE_EMAIL) because PHP provides a built-in email validation filter.
- Used filter_var($url, FILTER_VALIDATE_URL) instead of creating a custom URL regex.
- Used preg_match() to validate usernames, phone numbers, and ZIP codes.

### Rejected
- Rejected using ereg() because it was removed in PHP 7. Replaced it with preg_match().
- Rejected displaying raw $_POST values because this could create an XSS vulnerability.

### Improved
- Added {3,20} to the username regex to enforce the required username length.
- Added strlen() checks before regex validation to limit input length and reduce ReDoS risk.
- Added ^ and $ anchors to custom regex patterns to validate the entire input.
- Used htmlspecialchars() with ENT_QUOTES and UTF-8 when displaying submitted values.
- Replaced PHP 7 null-coalescing operators and strict types with PHP 5.6-compatible ternary checks.


## Ex 20-01 Error Handling

### Accepted
- Used try/catch with PDOException to handle database connection errors.
- Used error_log() to record exception messages instead of displaying them to users.
- Used finally blocks to close file resources and clean up statements.
- Used catch (Exception $e), compatible with PHP 5.6 exception handling.

### Rejected
- Rejected catch (Exception $e) followed by die($e->getMessage()) because it exposes internal error information.
- Rejected echo $e because it could expose exception details and stack traces to the browser.
- Rejected PHP 8 union catch types and the PHP 8 nullsafe operator because they are unsupported in PHP 5.6.

### Improved
- Created a custom DatabaseException class with PHP 5.6-compatible constructor signatures.
- Added explicit null checks when working with the database connection and query result.
- Separated database connection errors from query errors using individual error flags.
- Used DateTime and DateTimeZone("America/Chicago") to display the correct Apollo timezone.
- Added generic error messages so users do not see internal database or file errors.