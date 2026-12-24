import assert from 'node:assert/strict';
import test from 'node:test';
import {
  buildInstructorProfilePath,
  buildStudentProfilePath,
  extractUsernameFromEmail,
  normalizeProfileUsername,
} from '../src/utils/profileUsername.ts';

test('extractUsernameFromEmail derives lowercase local-part from Gmail and university emails', () => {
  assert.equal(extractUsernameFromEmail('tranthanhtung37@gmail.com'), 'tranthanhtung37');
  assert.equal(extractUsernameFromEmail('  Nguyen.Van.A@nttu.edu.vn  '), 'nguyen.van.a');
  assert.equal(extractUsernameFromEmail('student_01-test@icloud.com'), 'student_01-test');
  assert.equal(extractUsernameFromEmail(''), '');
  assert.equal(extractUsernameFromEmail(null), '');
});

test('normalizeProfileUsername strips leading @ and unsafe chars', () => {
  assert.equal(normalizeProfileUsername('@TranThanhTung37'), 'tranthanhtung37');
  assert.equal(normalizeProfileUsername('user%20name/../../etc'), 'username....etc');
});

test('buildInstructorProfilePath and buildStudentProfilePath map to /gv/:user and /sv/:user', () => {
  assert.equal(buildInstructorProfilePath('tranthanhtung37@gmail.com'), '/gv/tranthanhtung37');
  assert.equal(buildStudentProfilePath('sv.demo01@gmail.com'), '/sv/sv.demo01');
  assert.equal(buildInstructorProfilePath(''), '/admin');
  assert.equal(buildStudentProfilePath(''), '/lms');
});
